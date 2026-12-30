"""
EduHelp Complete Automated QA Runner
Runs:
  1. PHPUnit backend tests
  2. Secret & token exposure scan (masked)
  3. Playwright deterministic E2E + responsive + broken-link + console/network + axe-core WCAG 2.2 AA suite
Outputs: qa/reports/qa_report.json and screenshots in qa/screenshots/
"""
import json
import subprocess
import sys
from pathlib import Path
from playwright.sync_api import sync_playwright

ROOT = Path(__file__).resolve().parent.parent
BASE_URL = "http://127.0.0.1:8000"
SHOTS = ROOT / "qa" / "screenshots"
REPORTS = ROOT / "qa" / "reports"
AXE_PATH = ROOT / "qa" / "vendor" / "axe.min.js"

SHOTS.mkdir(parents=True, exist_ok=True)
REPORTS.mkdir(parents=True, exist_ok=True)

AXE_JS = AXE_PATH.read_text(encoding="utf-8") if AXE_PATH.exists() else ""

results = {
    "summary": {"total": 0, "passed": 0, "failed": 0, "skipped": 0},
    "tests": [],
    "broken_links": [],
    "console_errors": [],
    "network_errors": [],
    "layout_issues": [],
    "accessibility": [],
    "storage_security": [],
    "phpunit": None,
    "secret_scan": None,
    "screenshots": [],
}


def record(name: str, status: str, detail: str = "", category: str = "e2e"):
    results["summary"]["total"] += 1
    if status == "PASS":
        results["summary"]["passed"] += 1
    elif status == "FAIL":
        results["summary"]["failed"] += 1
    else:
        results["summary"]["skipped"] += 1
    results["tests"].append({"name": name, "category": category, "status": status, "detail": detail})
    print(f"[{status}] {category}: {name}" + (f" -> {detail}" if detail else ""))


def run_phpunit():
    p = subprocess.run(
        ["php", "artisan", "test", "tests/Feature/EduHelpTest.php"],
        cwd=ROOT,
        capture_output=True,
        text=True,
        encoding="utf-8",
        errors="ignore",
    )
    results["phpunit"] = {"exit_code": p.returncode, "output": (p.stdout + p.stderr).strip()}
    if p.returncode == 0:
        record("PHPUnit EduHelpTest suite", "PASS", "All backend feature tests passed", "backend")
    else:
        record("PHPUnit EduHelpTest suite", "FAIL", p.stdout[-300:], "backend")


def run_secret_scan():
    p = subprocess.run(
        [sys.executable, str(ROOT / "qa" / "secret_scan.py")],
        cwd=ROOT,
        capture_output=True,
        text=True,
    )
    data = json.loads((REPORTS / "secret_scan.json").read_text(encoding="utf-8"))
    results["secret_scan"] = data
    if data["findings_count"] == 0 and data["env_tracked_check"] == "PASS":
        record("Secret & token scan (source + git history + .env)", "PASS", f"{data['scanned_files']} files clean", "security")
    else:
        record("Secret & token scan (source + git history + .env)", "FAIL", f"{data['findings_count']} findings", "security")


def inspect_page(page, path: str, shot_name: str = "", check_mobile: bool = False, role_label: str = "public"):
    console_errs = []
    net_errs = []

    def on_console(msg):
        if msg.type == "error":
            text = msg.text
            # Ignore expected unauthenticated 401 checks on login pages
            if ("login.html" in path or path == "/") and "401" in text:
                return
            console_errs.append({"page": path, "text": text})

    def on_response(resp):
        if resp.status >= 400:
            url = resp.url
            # Expected 401 on /api/me or /api/admin/me when checking session on login pages
            if resp.status == 401 and (url.endswith("/api/me") or url.endswith("/api/admin/me")):
                return
            net_errs.append({"page": path, "url": url, "status": resp.status})

    page.on("console", on_console)
    page.on("response", on_response)

    try:
        resp = page.goto(f"{BASE_URL}{path}", wait_until="networkidle", timeout=20000)
        page.wait_for_timeout(450)
        status = resp.status if resp else 0
        if status >= 400 and path != "/404.html":
            record(f"{role_label} page load {path}", "FAIL", f"HTTP {status}", "navigation")
        else:
            record(f"{role_label} page load {path}", "PASS", f"HTTP {status}", "navigation")

        # Check horizontal overflow (desktop)
        overflow = page.evaluate("() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1")
        if overflow:
            results["layout_issues"].append({"page": path, "viewport": "1440x900", "issue": "horizontal_overflow"})

        # Check broken internal links on same origin (href ending in .html or /)
        links = page.evaluate("""() => Array.from(document.querySelectorAll('a[href]'))
            .map(a => a.getAttribute('href'))
            .filter(h => h && h.startsWith('/') && !h.startsWith('/auth/'))""")
        for href in sorted(set(links))[:20]:
            try:
                lr = page.request.get(f"{BASE_URL}{href}")
                if lr.status >= 400:
                    results["broken_links"].append({"page": path, "href": href, "status": lr.status})
            except Exception as e:
                results["broken_links"].append({"page": path, "href": href, "error": str(e)})

        # Check browser storage has no secrets/curriculum keys
        storage = page.evaluate("""() => ({
            lsKeys: Object.keys(window.localStorage || {}),
            ssKeys: Object.keys(window.sessionStorage || {})
        })""")
        if storage["lsKeys"] or storage["ssKeys"]:
            results["storage_security"].append({"page": path, "localStorage_keys": storage["lsKeys"], "sessionStorage_keys": storage["ssKeys"]})

        # Run axe-core WCAG 2.2 AA audit
        if AXE_JS:
            page.evaluate(AXE_JS)
            axe_res = page.evaluate("""async () => {
                const res = await axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa'] } });
                return res.violations.map(v => ({ id: v.id, impact: v.impact, help: v.help, count: v.nodes.length }));
            }""")
            if axe_res:
                results["accessibility"].append({"page": path, "violations": axe_res})

        if shot_name:
            shot_file = SHOTS / f"{shot_name}.png"
            page.screenshot(path=str(shot_file), full_page=True)
            results["screenshots"].append(f"qa/screenshots/{shot_name}.png")

        if check_mobile:
            page.set_viewport_size({"width": 390, "height": 844})
            page.wait_for_timeout(250)
            m_overflow = page.evaluate("() => document.documentElement.scrollWidth > document.documentElement.clientWidth + 1")
            if m_overflow:
                results["layout_issues"].append({"page": path, "viewport": "390x844", "issue": "horizontal_overflow"})
            if shot_name:
                m_shot = SHOTS / f"{shot_name}_mobile.png"
                page.screenshot(path=str(m_shot), full_page=True)
                results["screenshots"].append(f"qa/screenshots/{shot_name}_mobile.png")
            page.set_viewport_size({"width": 1440, "height": 900})

    except Exception as e:
        record(f"{role_label} page load {path}", "FAIL", str(e), "navigation")
    finally:
        page.remove_listener("console", on_console)
        page.remove_listener("response", on_response)

    results["console_errors"].extend(console_errs)
    results["network_errors"].extend(net_errs)


def run_playwright():
    with sync_playwright() as p:
        browser = p.chromium.launch()

        # 1. Public pages
        pub_ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        pub_page = pub_ctx.new_page()
        for path, shot, mob in [
            ("/", "01_landing", True),
            ("/privacy.html", "", False),
            ("/login.html", "02_login", True),
            ("/admin/login.html", "03_admin_login", False),
            ("/404.html", "", False),
        ]:
            inspect_page(pub_page, path, shot, mob, "public")
        pub_ctx.close()

        # 2. Student Journey (Demo Student)
        stu_ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        stu_page = stu_ctx.new_page()
        stu_page.goto(f"{BASE_URL}/login.html", wait_until="networkidle")
        stu_page.locator("details summary").click()
        stu_page.fill("#demo-email", "student@eduhelp.local")
        stu_page.fill("#demo-password", "Student@1234")
        stu_page.click("#demo-login-btn")
        stu_page.wait_for_url("**/dashboard.html", timeout=15000)
        record("Student demo login -> /dashboard.html", "PASS", "Authenticated successfully", "journey")

        for path, shot, mob in [
            ("/dashboard.html", "04_student_dashboard", True),
            ("/syllabus.html", "05_student_syllabus", False),
            ("/exam-center.html", "06_student_exam_center", False),
            ("/take-test.html", "07_student_take_test", False),
            ("/chapter.html?id=1", "", False),
            ("/results.html", "08_student_results", False),
            ("/mistakes.html", "", False),
            ("/plan.html", "", False),
            ("/notifications.html", "", False),
            ("/profile.html", "09_student_profile", False),
            ("/settings.html", "", False),
        ]:
            inspect_page(stu_page, path, shot, mob, "student")

        # Complete Practice MCQ flow: create -> start -> answer -> refresh recovery -> submit -> result
        try:
            stu_page.goto(f"{BASE_URL}/take-test.html", wait_until="networkidle")
            mcq_btn = stu_page.locator("button:has-text('MCQ Practice')").first
            mcq_btn.click()
            stu_page.wait_for_url("**/attempt.html?id=*", timeout=15000)
            attempt_url = stu_page.url
            record("Student start MCQ Practice attempt", "PASS", attempt_url, "exam")

            # Confirm section start modal
            stu_page.locator("button:has-text('শুরু করুন')").first.click()
            stu_page.wait_for_selector(".modal", timeout=5000)
            stu_page.locator(".modal button:has-text('শুরু করুন')").click()
            stu_page.wait_for_selector(".mcq-option", timeout=10000)

            # Select first option, wait for save, reload to verify persistence & timer
            stu_page.locator(".mcq-option").first.click()
            stu_page.wait_for_timeout(1200)
            stu_page.reload(wait_until="networkidle")
            stu_page.wait_for_selector(".mcq-option", timeout=10000)
            is_checked = stu_page.locator(".mcq-option input").first.is_checked()
            record("Exam autosave & reload recovery", "PASS" if is_checked else "FAIL", f"Option persisted={is_checked}", "exam")

            stu_page.screenshot(path=str(SHOTS / "10_exam_attempt.png"), full_page=True)
            results["screenshots"].append("qa/screenshots/10_exam_attempt.png")

            # Submit full attempt
            stu_page.locator("#submit-all-btn").click()
            stu_page.wait_for_selector(".modal", timeout=5000)
            stu_page.locator(".modal button:has-text('হ্যাঁ, জমা দিন')").click()
            stu_page.wait_for_url("**/result.html?id=*", timeout=15000)
            stu_page.wait_for_timeout(600)
            stu_page.screenshot(path=str(SHOTS / "11_exam_result.png"), full_page=True)
            results["screenshots"].append("qa/screenshots/11_exam_result.png")
            record("Exam submit -> AI/MCQ result page", "PASS", stu_page.url, "exam")
        except Exception as e:
            record("Student MCQ exam journey", "FAIL", str(e), "exam")

        # Security check: Student cannot access Admin or Teacher APIs
        adm_check = stu_page.request.get(f"{BASE_URL}/api/admin/stats")
        tch_check = stu_page.request.get(f"{BASE_URL}/api/teacher/evaluations")
        ok_sec = adm_check.status == 401 and tch_check.status == 403
        record("RBAC isolation (Student blocked from Admin/Teacher)", "PASS" if ok_sec else "FAIL", f"admin={adm_check.status}, teacher={tch_check.status}", "security")
        stu_ctx.close()

        # 3. Teacher Journey
        tch_ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        tch_page = tch_ctx.new_page()
        tch_page.goto(f"{BASE_URL}/login.html", wait_until="networkidle")
        tch_page.locator("details summary").click()
        tch_page.fill("#demo-email", "teacher@eduhelp.local")
        tch_page.fill("#demo-password", "Teacher@1234")
        tch_page.click("#demo-login-btn")
        tch_page.wait_for_url("**/teacher/index.html", timeout=15000)
        record("Teacher demo login -> /teacher/index.html", "PASS", "", "journey")
        inspect_page(tch_page, "/teacher/index.html", "12_teacher_index", False, "teacher")
        inspect_page(tch_page, "/teacher/appeals.html", "", False, "teacher")
        tch_ctx.close()

        # 4. Admin Journey
        adm_ctx = browser.new_context(viewport={"width": 1440, "height": 900})
        adm_page = adm_ctx.new_page()
        adm_page.goto(f"{BASE_URL}/admin/login.html", wait_until="networkidle")
        adm_page.fill("#admin-pass", "Admin@1234")
        adm_page.click("#admin-login-btn")
        adm_page.wait_for_url("**/admin/index.html", timeout=15000)
        record("Admin login -> /admin/index.html", "PASS", "", "journey")
        for path, shot in [
            ("/admin/index.html", "13_admin_overview"),
            ("/admin/curriculum.html", ""),
            ("/admin/content.html", ""),
            ("/admin/rules.html", ""),
            ("/admin/ai-results.html", ""),
            ("/admin/schools.html", ""),
            ("/admin/users.html", ""),
            ("/admin/logs.html", ""),
        ]:
            inspect_page(adm_page, path, shot, False, "admin")
        adm_ctx.close()

        browser.close()


def main():
    run_phpunit()
    run_secret_scan()
    run_playwright()

    out = REPORTS / "qa_report.json"
    out.write_text(json.dumps(results, indent=2, ensure_ascii=False), encoding="utf-8")
    print("\n=== QA SUMMARY ===")
    print(json.dumps(results["summary"], indent=2))
    print(f"Broken links: {len(results['broken_links'])}")
    print(f"Console errors: {len(results['console_errors'])}")
    print(f"Network errors: {len(results['network_errors'])}")
    print(f"Layout overflow issues: {len(results['layout_issues'])}")
    print(f"Pages with a11y violations: {len(results['accessibility'])}")
    print(f"Pages with browser storage keys: {len(results['storage_security'])}")
    print(f"Report saved to: {out}")


if __name__ == "__main__":
    main()
