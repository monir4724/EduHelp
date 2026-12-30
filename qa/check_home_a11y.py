from playwright.sync_api import sync_playwright
from pathlib import Path

axe_js = (Path(__file__).parent / "vendor" / "axe.min.js").read_text(encoding="utf-8")
with sync_playwright() as p:
    b = p.chromium.launch()
    ctx = b.new_context(viewport={"width": 1440, "height": 900})
    page = ctx.new_page()
    page.goto("http://127.0.0.1:8000/", wait_until="networkidle")
    page.evaluate(axe_js)
    v = page.evaluate("""async () => {
      const r = await axe.run(document, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa'] } });
      return r.violations.map(v => ({ id: v.id, nodes: v.nodes.map(n => ({ target: n.target, summary: n.failureSummary })) }));
    }""")
    print("HOME VIOLATIONS:", v)
    b.close()
