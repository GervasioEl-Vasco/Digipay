# JMeter Test Results

## Current ngrok run

- Tool: Apache JMeter 5.6.3
- Target: DigiPay through the ngrok HTTPS tunnel
- Workload: 25 virtual users, 10-second ramp-up, 90 seconds
- Test plan: [`plans/digipay-authenticated-load-test.jmx`](./plans/digipay-authenticated-load-test.jmx)
- Raw JTL and summary: [`results/authenticated/ngrok/`](./results/authenticated/ngrok/)
- HTML report: [`reports/ngrok-authenticated-25vu-90s/`](./reports/ngrok-authenticated-25vu-90s/)
- Screenshots: [`evidence/screenshots/`](./evidence/screenshots/)
  - `evidence/screenshots/` (root) — dashboard run ngrok, statistik sampler per rute, dan skenario publik historis
  - [`evidence/screenshots/ngrok-charts/`](./evidence/screenshots/ngrok-charts/) — enam grafik report HTML run ngrok (persentil, overview, over-time, active threads, hits/sec, transactions/sec)
  - [`evidence/screenshots/ngrok-report-pages/`](./evidence/screenshots/ngrok-report-pages/) — capture halaman penuh Response Times / Over Time / Throughput dari report HTML

The workload checks login and the authenticated GET pages for dashboard, history, payment, profile, top-up, and transfer. It does not submit balance-changing transactions or update profile data.

The authenticated plan reads `../raw-data/user-credentials.csv` relative to the `jmeter/` working directory. Supply this local file with `username,password` columns before running; credentials are intentionally excluded from the submission archive.

| Metric | Result |
|---|---:|
| Main sampler samples | 3,359 |
| Total samples including redirect sub-samples | 4,493 |
| Mean response time (main samplers) | 131.79 ms |
| Median response time | 109 ms |
| P95 response time | 255 ms |
| Maximum response time | 732 ms |
| Throughput | 37.32 requests/second |
| JMeter sample success | 100% |

The login sampler follows its redirect to the authenticated page. JMeter records HTTP 200 and 302 responses as successful samples, consistent with the plan's assertions.

## Historical public GET runs

Older public-only runs are retained in [`results/public/historical/`](./results/public/historical/). They exercise GET `/`, `/login`, and `/up`; their screenshots are labeled by virtual-user count and duration.

| Scenario | Requests | Success rate |
|---|---:|---:|
| 10 VU / 30 seconds | 245 | 100% |
| 25 VU / 60 seconds | 1,175 | 100% |
| 50 VU / 90 seconds | 3,225 | 100% |

Historical authenticated CSV runs, which are separate from the current ngrok run, are retained in [`results/authenticated/historical/`](./results/authenticated/historical/).

## Reproduce

From the repository root, run the safe authenticated test plan with JMeter installed and an active ngrok tunnel:

```bash
cd docs/submission/jmeter
jmeter -n \
  -t plans/digipay-authenticated-load-test.jmx \
  -Jthreads=25 -Jrampup=10 -Jduration=90 \
  -Jhost=<current-ngrok-host> -Jport=443 -Jprotocol=https \
  -l results/authenticated/manual-run.jtl \
  -e -o reports/manual-run
```

Do not run a report command with an output directory that already contains files; JMeter requires a new or empty report directory. The plan is read-only apart from login/session creation.
