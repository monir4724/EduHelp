"""
EduHelp Secret & Token Exposure Scanner
Scans source code, public/ assets, config files, and git history for exposed secrets.
NEVER prints actual credential values — all matches are masked.
"""
import json
import os
import re
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent

PATTERNS = [
    ("openai_or_ai_key", re.compile(r"\bsk-[A-Za-z0-9_-]{20,}\b")),
    ("google_api_key", re.compile(r"\bAIza[0-9A-Za-z_-]{35}\b")),
    ("aws_access_key", re.compile(r"\bAKIA[0-9A-Z]{16}\b")),
    ("github_token", re.compile(r"\bgh[pousr]_[A-Za-z0-9_]{30,}\b")),
    ("private_key_block", re.compile(r"-----BEGIN [A-Z ]*PRIVATE KEY-----")),
    ("supabase_service_jwt", re.compile(r"\beyJ[A-Za-z0-9_-]{20,}\.[A-Za-z0-9_-]{20,}\.[A-Za-z0-9_-]{20,}\b")),
    ("hardcoded_app_key", re.compile(r"base64:[A-Za-z0-9+/=]{32,}")),
    ("bcrypt_hash_in_code", re.compile(r"\$2[aby]\$\d{2}\$[./A-Za-z0-9]{53}")),
]

SCAN_DIRS = ["app", "config", "routes", "database", "public", "tests", "bootstrap"]
SKIP_EXTS = {".png", ".jpg", ".jpeg", ".gif", ".webp", ".ico", ".woff", ".woff2", ".sqlite", ".map"}
SKIP_PATHS = {"qa/vendor", "vendor", "node_modules"}


def mask(value: str) -> str:
    if len(value) <= 8:
        return "***"
    return f"{value[:4]}***{value[-3:]} (len={len(value)})"


def scan_text(text: str, location: str, findings: list):
    for name, regex in PATTERNS:
        for m in regex.finditer(text):
            findings.append({
                "type": name,
                "location": location,
                "masked_preview": mask(m.group(0)),
            })


def main():
    findings = []

    # 1. Verify .env is git-ignored and NOT tracked
    env_tracked = subprocess.run(
        ["git", "ls-files", ".env"],
        cwd=ROOT,
        capture_output=True,
        text=True,
    ).stdout.strip()
    env_status = "PASS" if not env_tracked else "FAIL"
    if env_tracked:
        findings.append({
            "type": "env_file_tracked_in_git",
            "location": ".env",
            "masked_preview": "TRACKED",
        })

    # 2. Scan working tree files
    scanned_files = 0
    for d in SCAN_DIRS:
        base = ROOT / d
        if not base.exists():
            continue
        for path in base.rglob("*"):
            if not path.is_file():
                continue
            rel = str(path.relative_to(ROOT)).replace("\\", "/")
            if any(rel.startswith(sp) for sp in SKIP_PATHS):
                continue
            if path.suffix.lower() in SKIP_EXTS:
                continue
            try:
                content = path.read_text(encoding="utf-8", errors="ignore")
            except Exception:
                continue
            scanned_files += 1
            scan_text(content, f"file:{rel}", findings)

    # 3. Scan git history (last 20 commits)
    git_log = subprocess.run(
        ["git", "log", "-n", "20", "-p", "--no-color", "--", ":!qa/vendor/*"],
        cwd=ROOT,
        capture_output=True,
        text=True,
        encoding="utf-8",
        errors="ignore",
    )
    if git_log.returncode == 0 and git_log.stdout:
        scan_text(git_log.stdout, "git-history", findings)

    # 4. Check public/ JS never exposes server-only secrets/keys
    js_key_hits = []
    for path in (ROOT / "public" / "assets" / "js").rglob("*.js"):
        rel = str(path.relative_to(ROOT)).replace("\\", "/")
        content = path.read_text(encoding="utf-8", errors="ignore")
        for kw in ["SERVICE_ROLE", "ADMIN_PASSWORD_HASH", "JOB_SECRET", "AI_API_KEY", "GOOGLE_CLIENT_SECRET"]:
            if kw in content:
                js_key_hits.append({"type": "env_name_in_frontend_js", "location": f"file:{rel}", "masked_preview": kw})

    findings.extend(js_key_hits)

    report = {
        "env_tracked_check": env_status,
        "scanned_files": scanned_files,
        "findings_count": len(findings),
        "findings": findings,
    }

    out = ROOT / "qa" / "reports" / "secret_scan.json"
    out.parent.mkdir(parents=True, exist_ok=True)
    out.write_text(json.dumps(report, indent=2), encoding="utf-8")
    print(f"Secret scan done: {scanned_files} files scanned, {len(findings)} findings, .env tracked={env_status}")


if __name__ == "__main__":
    main()
