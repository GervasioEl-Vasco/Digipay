# Checklist Berkas Pengujian & Standarisasi UKPL — DigiPay

**Kelompok 5:** Khoiri Faldi Marwan Hakim (H1D024105), M. Zacky Makarim, Saskia Dwi Purnama  
**Dosen Pengampu:** M. Sakmar, M.Kom. | Informatika UNSOED

## Status Kelengkapan Berkas

- [x] **Laporan Standarisasi ISO 25010 & UAT:** `pdf/Laporan-Standarisasi-ISO25010-UAT-Debugging.pdf`
- [x] **Dokumen Teknis Matriks & Debugging:** `STANDARISASI-PENGUJIAN-DAN-DEBUGGING-DIGIPAY.md`
- [x] **Draft Publikasi Jurnal JUTIF:** `pdf/Draft-Jurnal-JUTIF-Kelompok 5.pdf` (format 2 kolom terstandarisasi ISO 25010)
- [x] **Laporan Hasil Pengolahan Data:** `pdf/Laporan-Pengolahan-Data.pdf`
- [x] **File Pengolahan Excel:** `pengolahan-data-digipay.xlsx`
- [x] **File Raw Data (File Responses Pengganti):**
  - Rute Publik: `raw-data/jmeter-pilot-10vu-30s.csv`, `jmeter-25vu-60s.csv`, `jmeter-50vu-90s.csv`
  - Rute Terautentikasi: `raw-data/load-test-auth-5vu-30s.csv`, `load-test-auth-10vu-60s.csv`, `load-test-auth-25vu-90s.csv`
- [x] **Test Plan Otomasi JMeter (JMX):**
  - `raw-data/digipay-readonly-load-test.jmx` (publik)
  - `raw-data/digipay-authenticated-load-test.jmx` (authenticated)
- [x] **Tiga Berkas PDF Jurnal Referensi:** `references/` (KHARISMA Tech, JIITUJ, JUSTIN)
- [x] **Bukti Tangkapan Layar Pengujian:** `evidence/screenshots/` (Dashboard JMeter 10/25/50 VU + Lighthouse)
- [x] **Laporan dan Mentah Audit Google Lighthouse:** `lighthouse/` (10 JSON report, CSV summary)
- [x] **Hasil Pengujian Ngrok:** `raw-data/load-test-authenticated-ngrok-25vu-90s.jtl` dan `jmeter-authenticated-ngrok-25vu-90s-report/`
- [x] **Lima Audit Lighthouse per Halaman:** `lighthouse/ngrok-2026-11-23/`
- [x] **Screenshot dan Log Eksekusi:** `evidence/screenshots/ngrok-2026-11-23/` dan `ngrok-test-execution-log.txt`

## Keselarasan Model Pengujian terhadap Materi Kuliah

| Aspek Materi Kuliah | Implementasi pada Proyek DigiPay | Bukti / Dokumen Terkait |
| :--- | :--- | :--- |
| **User Acceptance Testing (UAT)** | Penerapan 4 fase siklus UAT & validasi kebutuhan bisnis transaksi finansial | Dokumen Standarisasi & Laporan PDF |
| **Validasi Ahli (Formula P)** | Perhitungan kuantitatif $P = (f/N) \times 100\% = 91,88\%$ (Kategori Sangat Baik/Valid) | Bab 1 Laporan Standarisasi |
| **Tools Automation Testing** | Apache JMeter 5.6.3 (Load/Stress Testing) dan Google Lighthouse 13.6.0 | Raw data JTL/JSON & Test Plan JMX |
| **Model Mutu ISO/IEC 25010** | Matriks kuantitatif *Performance Efficiency* (latency, throughput) & *Usability* | Tabel 1 Matriks Kualitas ISO 25010 |
| **Standarisasi ISO 29119** | Standarisasi Test Plan, Test Case, dan Bug/Incident Reporting | Test Plan JMX & README |
| **Kategori Performance Testing** | Timing, Stress (10–50 VU), Volume (9.625 req), dan Reliability | Raw data load test |
| **Alur & Seni Debugging** | Investigasi degradasi 25 VU menggunakan metode *Cause Elimination* (Myers) | Bab 3 Laporan Standarisasi |
| **Evaluasi Van Vleck (1989)** | Analisis 3 pertanyaan wajib koreksi bug (Replikasi pola N+1, efek caching, & Redis) | Bab 3 Laporan Standarisasi |
