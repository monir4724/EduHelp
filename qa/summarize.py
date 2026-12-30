import json
from pathlib import Path

d = json.loads((Path(__file__).parent / "reports" / "qa_report.json").read_text(encoding="utf-8"))

print("=== CONSOLE ERRORS ===")
for p, t in sorted({(x["page"], x["text"][:160]) for x in d["console_errors"]}):
    print(f"  {p} | {t}")

print("\n=== NETWORK ERRORS ===")
for p, u, s in sorted({(x["page"], x["url"], x["status"]) for x in d["network_errors"]}):
    print(f"  {p} | {s} | {u}")

print("\n=== A11Y VIOLATIONS ===")
vmap = {}
for item in d["accessibility"]:
    for v in item["violations"]:
        key = v["id"]
        if key not in vmap:
            vmap[key] = [v["impact"], v["help"], []]
        vmap[key][2].append(item["page"])
for k, (imp, hlp, pgs) in vmap.items():
    print(f"  [{imp}] {k}: {hlp} ({len(pgs)} pages: {pgs[:5]})")
