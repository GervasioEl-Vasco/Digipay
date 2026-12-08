# Lighthouse Audit Artifacts

Lighthouse evidence is kept separate from JMeter evidence:

- `route-coverage-ngrok/` contains the JSON audits and summary for all ten UI pages.
- `ngrok/` contains repeated Landing/Login runs and their summary.
- `evidence/page-screenshots/` contains screenshots of the DigiPay pages.
- `evidence/report-screenshots/` contains one representative Lighthouse report screenshot per audited page. These are individual runs, not median reports.
- `evidence/single-run-captures/` contains the additional Landing/Login single-run HTML/PNG captures and page images.
- `evidence/trust-safety-captures/` contains the Best Practices "Trust and Safety" section captures (Landing/Login) used as visual evidence for OBS-02: no CSP enforcement, no HSTS, and no frame-control policy on the audited pages. The `*-detail.png` variants crop the gauges plus the five audit findings; the full-section captures are retained alongside.
- `tools/ngrok-header-extension/` contains the browser extension that scopes ngrok's warning-bypass header to the ngrok host.
- `baseline-before-optimization/` contains the earlier Lighthouse baseline JSON and summary CSV; it is retained separately from the current ngrok run.

The current ten-page summary is `route-coverage-ngrok/summary.csv`. Four pages exceed the 2,500 ms median LCP threshold, and the Profile Accessibility score is 77; details and testcase mappings are in `../raw-data/full-route-test-cases.md`.
