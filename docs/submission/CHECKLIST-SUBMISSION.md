# Checklist Berkas Progress UKPL — DigiPay

**Kelompok 5:** Khoiri Faldi Marwan Hakim, M. Zacky Makarim, Saskia Dwi Purnama

## Status Berkas

- [x] **Laporan hasil pengolahan data** → `pdf/Laporan-Pengolahan-Data.pdf`
- [x] **File pengolahan Excel** → `pengolahan-data-digipay.xlsx`
- [x] **Draft jurnal JUTIF** → `pdf/Draft-Jurnal-JUTIF-Kelompok 5.pdf` (identitas penulis sudah terisi)
- [x] **Raw data / file responses:**
  - Endpoint publik: `raw-data/jmeter-pilot-10vu-30s.csv`, `jmeter-25vu-60s.csv`, `jmeter-50vu-90s.csv`
  - Endpoint authenticated: `raw-data/load-test-auth-5vu-30s.csv`, `load-test-auth-10vu-60s.csv`, `load-test-auth-25vu-90s.csv`
- [x] **Bukti proses pengujian (pengganti share GForm)** → `evidence/screenshots/` (5 PNG: JMeter 10/25/50 VU + Lighthouse)
- [x] **Test plan JMeter:**
  - `raw-data/digipay-readonly-load-test.jmx` (endpoint publik)
  - `raw-data/digipay-authenticated-load-test.jmx` (endpoint authenticated)
- [x] **Tiga PDF jurnal referensi** → `references/`:
  - `02-pengujian-website-invitees-jmeter.pdf` (KHARISMA Tech 2023)
  - `02-performance-testing-jiituj-indrianto.pdf` (JIITUJ 2023)
  - `03-pengujian-aplikasi-load-testing-justin.pdf` (JUSTIN 2020)
- [x] **Audit Lighthouse** → `lighthouse/` (laporan PDF, CSV ringkasan, 10 JSON report)

## Penggantian GForm

Metode penelitian menggunakan **load testing** (JMeter + Lighthouse), bukan survei. Pengganti:

| Syarat Asli | Pengganti |
|---|---|
| Bukti share Google Form | Screenshot dashboard JMeter & Lighthouse di `evidence/screenshots/` |
| File responses | Raw CSV JMeter (publik + authenticated) di `raw-data/` |

## Catatan

- Endpoint publik diuji pada 10, 25, 50 VU → 0% error, avg RT < 7ms
- Endpoint authenticated diuji pada 5, 10, 25 VU → success rate 99,5%+, avg RT meningkat di 25 VU (~126ms) karena session + DB queries
- Lighthouse: median Performance Score 91 (landing) dan 92 (login)
