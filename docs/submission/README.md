# Berkas Submission Progress UKPL — DigiPay

Arsip ini berisi seluruh berkas yang dibutuhkan untuk pengumpulan laporan progress proyek mata kuliah **Uji Kualitas Perangkat Lunak (UKPL)**.

**Kelompok 5:** Khoiri Faldi Marwan Hakim, M. Zacky Makarim, Saskia Dwi Purnama
**Program Studi:** Informatika, Fakultas Teknik, Universitas Jenderal Soedirman

---

## Daftar Berkas

| Kebutuhan Tugas | Berkas |
|---|---|
| Laporan hasil pengolahan data | `pdf/Laporan-Pengolahan-Data.pdf` |
| File pengolahan (Excel) | `pengolahan-data-digipay.xlsx` |
| Raw data endpoint publik (GET) | `raw-data/jmeter-pilot-10vu-30s.csv` `raw-data/jmeter-25vu-60s.csv` `raw-data/jmeter-50vu-90s.csv` |
| Raw data endpoint authenticated (GET) | `raw-data/load-test-auth-5vu-30s.csv` `raw-data/load-test-auth-10vu-60s.csv` `raw-data/load-test-auth-25vu-90s.csv` |
| Bukti proses pengujian (pengganti share GForm) | `evidence/screenshots/` (5 PNG: dashboard JMeter 10/25/50 VU + Lighthouse landing/login) |
| Jurnal referensi minimal 3 PDF | `references/` (3 file PDF) |
| Draft jurnal JUTIF | `pdf/Draft-Jurnal-JUTIF-Kelompok 5.pdf` |

---

## Metode Pengujian

Penelitian ini menggunakan **load testing** dengan Apache JMeter, bukan survei/kuesioner.

---

## A. Load Test Endpoint Publik (Read-only)

Test plan: `raw-data/digipay-readonly-load-test.jmx`

**Endpoint yang diuji:** `GET /` &nbsp;|&nbsp; `GET /login` &nbsp;|&nbsp; `GET /up`

### Hasil

| Skenario | Total Req | Avg RT (ms) | P95 (ms) | Throughput | Error |
|---|---|---|---|---|---|
| 10 VU / 30s | 245 | 6,47 | 9 | 8,17 req/s | 0% |
| 25 VU / 60s | 1.175 | 6,03 | 7 | 19,58 req/s | 0% |
| 50 VU / 90s | 3.225 | 5,80 | 7 | 35,83 req/s | 0% |

---

## B. Load Test Endpoint Authenticated

Test plan: `raw-data/digipay-authenticated-load-test.jmx`

**Endpoint yang diuji:** `GET /dashboard` &nbsp;|&nbsp; `GET /topup` &nbsp;|&nbsp; `GET /transfer` &nbsp;|&nbsp; `GET /payment` &nbsp;|&nbsp; `GET /history` &nbsp;|&nbsp; `GET /profile`

### Hasil per Skenario

| Skenario | Total Req | Avg RT (ms) | Median (ms) | P95 (ms) | Success Rate |
|---|---|---|---|---|---|
| 5 VU / 30s | 1.223 | 12,61 | 8 | 13 | 99,59% |
| 10 VU / 60s | 4.864 | 12,44 | 8 | 12 | 99,79% |
| 25 VU / 90s | 9.625 | 125,94 | 114 | 169 | 99,74% |

### Performa per Endpoint (25 VU, 90s)

| Endpoint | Avg (ms) | Median (ms) | Max (ms) | Success Rate |
|---|---|---|---|---|
| /dashboard | 154,07 | 121 | 4.094 | 100% |
| /history | 124,81 | 123 | 262 | 100% |
| /payment | 118,14 | 117 | 221 | 100% |
| /topup | 116,67 | 115 | 240 | 100% |
| /profile | 108,52 | 105 | 270 | 100% |
| /transfer | 100,71 | 96 | 236 | 100% |

### Perbandingan Publik vs Authenticated

| Load | Public Avg (ms) | Authenticated Avg (ms) |
|---|---|---|
| 5–10 VU | 6,0–6,5 | 12,4–12,6 |
| 25 VU | 5,8 | 125,9 |

> Authenticated routes lebih lambat karena melibatkan session management, database queries, dan rendering data dinamis.

---

## C. Audit Frontend — Google Lighthouse

**Versi:** Lighthouse 13.5.0, Chrome for Testing 154.x, mode mobile (5 run per halaman)

| Halaman | Median Performance | Median LCP (ms) | Median TBT (ms) | Median CLS |
|---|---|---|---|---|
| Landing `/` | 91 | 2.809 | 0 | 0,00258 |
| Login `/login` | 92 | 2.654 | 0 | 0,00013 |

Raw data: `lighthouse/` (10 JSON report, laporan PDF, ringkasan CSV)

---

## Referensi Jurnal

Detail lengkap ada di `REFERENSI.md`.

1. Tejaya et al. — *Pengujian Website Invitees Menggunakan Metode Load Testing dengan Apache JMeter* — KHARISMA Tech, 2023
2. Indrianto — *Performance Testing on Web Information System Using Apache JMeter and BlazeMeter* — JIITUJ, 2023
3. Permatasari — *Pengujian Aplikasi menggunakan metode Load Testing dengan Apache JMeter pada Sistem Informasi Pertanian* — JUSTIN, 2020
