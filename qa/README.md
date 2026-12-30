# EduHelp Automated QA & Agentic Testing System

This folder integrates automated functional, visual, accessibility, security, and backend testing into EduHelp **without altering application business logic**.

## Reference Repository Evaluation

| Repository | Role | Decision | Rationale |
| --- | --- | --- | --- |
| `microsoft/playwright` | Deterministic E2E, visual, network & responsive testing | **Integrated** | Pre-installed (Python Playwright + Chromium 156); fast, zero extra Docker overhead, MIT/Apache-2.0. |
| `dequelabs/axe-core` | WCAG 2.2 AA accessibility auditing | **Integrated** | Stored locally at `qa/vendor/axe.min.js` (v4.10.2); lightweight, zero server dependencies. |
| `trufflesecurity/trufflehog` | Secret & git history scanning | **Custom scanner + CI option** | Binary not installed locally; `qa/secret_scan.py` scans source, `public/`, and git history with masked output. |
| `betterleaks/betterleaks` | Fast secret detection | **CI option** | Optional drop-in CI binary alongside `qa/secret_scan.py`. |
| `web-infra-dev/midscene` | AI exploratory visual testing | **Recommended optional add-on** | Use `@midscene/web` with Playwright in CI/staging when an LLM API key is configured. |
| `browserbase/stagehand` | AI browser SDK | **Skipped (overlap)** | Overlaps with Playwright + Midscene; requires external LLM API key. |
| `test-zeus-ai/testzeus-hercules` | Multi-agent testing framework | **Skipped (heavy)** | Requires Docker/AG2 + paid LLM keys; disproportionate for a 2-person MVP. |
| `oursky/skytest-agent` | Self-hosted AI test platform | **Skipped (heavy)** | Full DB/runner platform overhead. |
| `adobe/frontend-regression-validator` | Visual regression tool | **Skipped (overlap)** | Covered natively by Playwright full-page screenshots. |

## How to Run Locally

Ensure the local server is running (`php artisan serve --host=127.0.0.1 --port=8000`) and demo users are seeded (`php artisan db:seed --class=DemoUserSeeder`):

```powershell
python qa/run_qa.py
```

Outputs:
- `qa/reports/qa_report.json` — full structured report
- `qa/reports/secret_scan.json` — masked secret scan report
- `qa/screenshots/*.png` — desktop & mobile screenshots
