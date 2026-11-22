# Full Route and Functional Test Cases

**Execution date:** 23 November 2026  
**Target:** DigiPay through the ngrok HTTPS URL recorded in `ngrok-test-execution-log.txt`  
**Result:** 33 passed, 0 failed  
**Test utility:** `functional-route-smoke.sh`  
**Machine-readable results:** `functional-route-smoke-ngrok.csv`

The test account CSV is a local prerequisite and is intentionally not included in the submission archive. The script prints account roles and HTTP results only; it does not print passwords.

Lighthouse page audits use the host-scoped extension in `ngrok-lighthouse-header-extension/`. It adds ngrok's browser-warning bypass only to DigiPay requests, leaving third-party asset requests untouched.

## Scope and Safety

The suite covers all application routes listed by `php artisan route:list`, public and authenticated page rendering, regular-user/admin access control, logout/session behavior, and safe validation paths for each form action. It sends invalid inputs to transaction and profile mutation endpoints, so those requests stop at validation and do not change balances, profile data, transactions, or stored files. Unsigned local-storage reads/writes are checked without a signature; both must be rejected.

Successful top-up, transfer, bill payment, profile update, and signed file upload are deliberately not submitted against the configured live database/storage. Those success paths require an isolated database/storage fixture or an approved rollback procedure.

### JMeter workload coverage

JMeter tests multiple endpoints in the same load run; the full route-level sampler results are captured together in the route statistics screenshot below. The public GET workload covers `/`, `/up`, and `/login`. The authenticated workload exercises login and the user-facing GET pages `/dashboard`, `/topup`, `/transfer`, `/payment`, `/history`, and `/profile`, using 25 virtual users for 90 seconds through ngrok. JMeter is used here for safe repeated page-load traffic, not as the 33-case functional suite: admin authorization, form validation, storage signature checks, and successful state-changing transactions are covered or bounded separately.

## Test Case Results

| ID | Scenario and steps | Expected | Actual | Result |
|---|---|---:|---:|---|
| FR-01 | Open the landing page `/` as a guest. | HTTP 200 | 200 | PASS |
| FR-02 | Open the login page `/login` as a guest. | HTTP 200 | 200 | PASS |
| FR-03 | Open the registration page `/register` as a guest. | HTTP 200 | 200 | PASS |
| FR-04 | Open the framework health endpoint `/up`. | HTTP 200 | 200 | PASS |
| FR-05 | GET an absent local-storage path without a signed URL. | HTTP 403 | 403 | PASS |
| FR-06 | PUT an empty body to an absent local-storage path without a signed upload URL; verify no file was created. | HTTP 403; no file | 403; no file | PASS |
| FR-07 | Open `/dashboard` without an authenticated session. | HTTP 302 to login | 302 | PASS |
| FR-08 | Submit invalid credentials to `POST /login`. | HTTP 302 back to login | 302 | PASS |
| FR-09 | Submit incomplete/invalid fields to `POST /register`. | HTTP 422 validation response | 422 | PASS |
| FR-10 | Log in with the regular test account. | Final HTTP 200 | 200 | PASS |
| FR-11 | Open `/dashboard` as the regular user. | HTTP 200 | 200 | PASS |
| FR-12 | Open `/topup` as the regular user. | HTTP 200 | 200 | PASS |
| FR-13 | Open `/transfer` as the regular user. | HTTP 200 | 200 | PASS |
| FR-14 | Open `/payment` as the regular user. | HTTP 200 | 200 | PASS |
| FR-15 | Open `/history` as the regular user. | HTTP 200 | 200 | PASS |
| FR-16 | Open `/profile` as the regular user. | HTTP 200 | 200 | PASS |
| FR-17 | Open `/admin/dashboard` as the regular user without following redirects. | HTTP 302; admin page denied | 302 | PASS |
| FR-18 | Submit `amount=0` to `POST /topup`. | HTTP 422 validation response; no balance change | 422 | PASS |
| FR-19 | Submit an empty phone number to `POST /transfer/find-user`. | HTTP 422 validation response | 422 | PASS |
| FR-20 | Look up a nonexistent phone number through `POST /transfer/find-user`. | HTTP 404; no data change | 404 | PASS |
| FR-21 | Submit `amount=0` to `POST /transfer`. | HTTP 422 validation response; no transfer | 422 | PASS |
| FR-22 | Submit a nonexistent bill ID to `POST /payment`. | HTTP 422 validation response; no debit | 422 | PASS |
| FR-23 | Submit blank name/phone fields to `PUT /profile`. | HTTP 422 validation response; no profile change | 422 | PASS |
| FR-24 | Log out with the current session and its CSRF token through `POST /logout`. | HTTP 302 | 302 | PASS |
| FR-25 | Open `/dashboard` using the logged-out session. | HTTP 302 to login | 302 | PASS |
| FR-26 | Log in with the administrator test account. | Final HTTP 200 | 200 | PASS |
| FR-27 | Open `/dashboard` as the administrator. | HTTP 200 | 200 | PASS |
| FR-28 | Open `/topup` as the administrator. | HTTP 200 | 200 | PASS |
| FR-29 | Open `/transfer` as the administrator. | HTTP 200 | 200 | PASS |
| FR-30 | Open `/payment` as the administrator. | HTTP 200 | 200 | PASS |
| FR-31 | Open `/history` as the administrator. | HTTP 200 | 200 | PASS |
| FR-32 | Open `/profile` as the administrator. | HTTP 200 | 200 | PASS |
| FR-33 | Open `/admin/dashboard` as the administrator. | HTTP 200 | 200 | PASS |

## Page Screenshots

The screenshots below show the actual DigiPay pages captured during Lighthouse audits. They are separate from Lighthouse result-report screenshots listed in the next section. Full Lighthouse JSON reports are in `../lighthouse/route-coverage-ngrok-2026-11-23/`.

| Page | Screenshot |
|---|---|
| Landing | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/landing.jpg` |
| Login | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/login.jpg` |
| Registration | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/register.jpg` |
| User dashboard | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/user-dashboard.jpg` |
| Top-up | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/user-topup.jpg` |
| Transfer | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/user-transfer.jpg` |
| Bill payment | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/user-payment.jpg` |
| Transaction history | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/user-history.jpg` |
| Profile | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/user-profile.jpg` |
| Admin dashboard | `../evidence/screenshots/route-coverage-ngrok-2026-11-23/admin-dashboard.jpg` |

## Lighthouse Results and Findings

Lighthouse 13.6.0 audited all ten UI pages. Pages with an observed boundary miss were measured five times; registration and transaction history have one recorded audit. The complete median table and raw JSON are in `../lighthouse/route-coverage-ngrok-2026-11-23/`.

| Page | Runs | Performance | Accessibility | LCP median (ms) | CLS median | TBT median (ms) |
|---|---:|---:|---:|---:|---:|---:|
| Landing | 5 | 93 | 96 | 2,418.03 | 0 | 0 |
| Login | 5 | 95 | 97 | 2,402.62 | 0 | 0 |
| Registration | 1 | 95 | 97 | 2,301.04 | 0 | 0 |
| Dashboard | 5 | 91 | 90 | 2,732.56 | 0 | 0 |
| Top-up | 5 | 92 | 92 | 2,473.11 | 0 | 0 |
| Transfer | 5 | 91 | 92 | 2,590.37 | 0 | 0 |
| Bill payment | 5 | 91 | 87 | 2,782.66 | 0 | 0 |
| Transaction history | 1 | 96 | 95 | 2,312.67 | 0 | 0 |
| Profile | 5 | 93 | 77 | 2,434.10 | 0 | 0 |
| Admin dashboard | 5 | 92 | 87 | 2,592.54 | 0 | 0 |

All pages meet the Lighthouse Performance threshold of 85 and the CLS threshold of 0.1. The median LCP threshold of 2,500 ms is exceeded on dashboard, transfer, bill payment, and admin dashboard. The profile Accessibility median is 77; Lighthouse identifies unlabeled profile inputs, invalid heading order, and insufficient color contrast. Payment and admin dashboard also have heading-order and contrast findings. These findings are recorded for follow-up; no application code was changed as part of this test run.

The five-run median on top-up is 2,473.11 ms LCP, close to the 2,500 ms boundary. All ten audits recorded zero browser console errors. The SEO score is 45 on this ngrok-hosted run; the raw reports include the underlying crawlability/metadata checks. SEO was not an acceptance threshold for this wallet UI.

Run-to-run LCP ranges (five-run routes, rounded to milliseconds): Landing 2,384–2,669; Login 2,168–2,668; Dashboard 2,557–2,748; Top-up 2,300–2,804; Transfer 2,457–2,786; Payment 2,677–6,352; Profile 2,210–2,553; Admin dashboard 2,333–3,384. Separate Lighthouse HTML report captures are individual runs, not part of these medians: Landing recorded Performance 70/LCP 3,900 ms and Login Performance 90/LCP 2,700 ms. Those captures demonstrate additional variability and are retained as HTML/PNG evidence in `../evidence/screenshots/ngrok-2026-11-23/`.

## Tool Result Screenshots

These are screenshots of Apache JMeter-generated HTML result dashboards and official Lighthouse report pages rendered from the saved raw audit JSON. Each Lighthouse screenshot shows one recorded run selected nearest to that route's median LCP; it is a representative run, not a five-run aggregate. The exact median and run counts remain in the table above and `../lighthouse/route-coverage-ngrok-2026-11-23/summary.csv`.

### Apache JMeter

| Test scenario | Screenshot evidence |
|---|---|
| Public GET load, 10 VU / 30 seconds | `../evidence/screenshots/01-jmeter-dashboard-10vu.png` |
| Public GET load, 25 VU / 60 seconds | `../evidence/screenshots/02-jmeter-dashboard-25vu.png` |
| Public GET load, 50 VU / 90 seconds | `../evidence/screenshots/03-jmeter-dashboard-50vu.png` |
| Authenticated ngrok load, 25 VU / 90 seconds | `../evidence/screenshots/ngrok-2026-11-23/jmeter-report.png` |
| Full sampler breakdown from authenticated ngrok run; route metrics, first half | `../evidence/screenshots/ngrok-2026-11-23/jmeter-authenticated-route-statistics-1.png` |
| Full sampler breakdown from authenticated ngrok run; route metrics, second half | `../evidence/screenshots/ngrok-2026-11-23/jmeter-authenticated-route-statistics-2.png` |

### Lighthouse report per UI page

| Page / test | Lighthouse report screenshot |
|---|---|
| Landing | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/landing-lighthouse-run-2.png` |
| Login | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/login-lighthouse-run-3.png` |
| Registration | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/register-lighthouse-run-1.png` |
| User dashboard | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/user-dashboard-lighthouse-run-5.png` |
| Top-up | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/user-topup-lighthouse-run-3.png` |
| Transfer | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/user-transfer-lighthouse-run-3.png` |
| Bill payment | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/user-payment-lighthouse-run-4.png` |
| Transaction history | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/user-history-lighthouse-run-1.png` |
| Profile | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/user-profile-lighthouse-run-5.png` |
| Admin dashboard | `../evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/admin-dashboard-lighthouse-run-4.png` |

## Reproduction

```bash
BASE_URL='https://<current-ngrok-host>' \
  CREDENTIALS_FILE='docs/submission/raw-data/user-credentials.csv' \
  bash docs/submission/raw-data/functional-route-smoke.sh \
  > docs/submission/raw-data/functional-route-smoke-ngrok.csv
```

The credentials file stays local and must not be added to the submission archive. The script requires `curl`, `bash`, and network access to the active ngrok tunnel.
