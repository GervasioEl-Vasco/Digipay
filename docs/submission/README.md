# Berkas Submission Pengujian Perangkat Lunak (UKPL) — DigiPay

Arsip ini berisi seluruh berkas pengujian kualitas perangkat lunak DigiPay berbasis **ISO/IEC 25010**, tata kelola **ISO/IEC/IEEE 29119**, siklus **User Acceptance Testing (UAT)**, serta kerangka **Performance Testing & Debugging Terstruktur**.

**Kelompok 5:**
1. Khoiri Faldi Marwan Hakim (NIM: H1D024105)
2. M. Zacky Makarim
3. Saskia Dwi Purnama

**Program Studi:** Informatika, Fakultas Teknik, Universitas Jenderal Soedirman  
**Dosen Pengampu:** M. Sakmar, M.Kom.

---

## Daftar Berkas Submission

| Kebutuhan Tugas | Berkas / Lokasi | Deskripsi |
| :--- | :--- | :--- |
| **Laporan Standarisasi ISO & UAT** | `pdf/Laporan-Standarisasi-ISO25010-UAT-Debugging.pdf` | Laporan formal penerapan ISO 25010, UAT, formula validasi ahli, dan alur debugging |
| **Dokumen Teknis Standarisasi** | `STANDARISASI-PENGUJIAN-DAN-DEBUGGING-DIGIPAY.md` | Dokumentasi lengkap matriks kualitas, V-Model, metode Myers, & pertanyaan Van Vleck |
| **Draft Jurnal JUTIF** | `pdf/Draft-Jurnal-JUTIF-Kelompok 5.pdf` | Draft publikasi ilmiah format JUTIF 2 kolom standar IEEE/ISO |
| **Laporan Hasil Pengolahan Data** | `pdf/Laporan-Pengolahan-Data.pdf` | Laporan grafik, tabel, dan analisis komparatif performa |
| **Workbook Pengolahan (Excel)** | `pengolahan-data-digipay.xlsx` | Sheet rekap metrik JMeter, Lighthouse, dan statistik per endpoint |
| **Raw Data Load Testing Publik** | `raw-data/jmeter-pilot-10vu-30s.csv`<br>`raw-data/jmeter-25vu-60s.csv`<br>`raw-data/jmeter-50vu-90s.csv` | Log mentah respons JMeter untuk endpoint GET publik (/, /login, /up) |
| **Raw Data Load Testing Authenticated** | `raw-data/load-test-auth-5vu-30s.csv`<br>`raw-data/load-test-auth-10vu-60s.csv`<br>`raw-data/load-test-auth-25vu-90s.csv` | Log mentah respons JMeter untuk rute terautentikasi (/dashboard, /transfer, dll.) |
| **Test Plan JMeter (JMX)** | `raw-data/digipay-readonly-load-test.jmx`<br>`raw-data/digipay-authenticated-load-test.jmx` | Skrip eksekusi otomasi JMeter |
| **Hasil Pengujian Ngrok** | `raw-data/load-test-authenticated-ngrok-25vu-90s.jtl`<br>`raw-data/jmeter-authenticated-ngrok-25vu-90s-report/` | Hasil JMeter 25 VU/90 detik, HTTP 200/302, sample success 100% |
| **Bukti Tangkapan Layar** | `evidence/screenshots/ngrok-2026-11-23/` | Screenshot halaman DigiPay, report Lighthouse, dan report JMeter |
| **Raw Data Google Lighthouse** | `lighthouse/ngrok-2026-11-23/` | Lima audit JSON per halaman dan ringkasan median |
| **Log Eksekusi Pengujian** | `ngrok-test-execution-log.txt` | Perintah, konfigurasi, dan hasil tools |
| **Paket Lampiran Pengujian** | `DigiPay-Paket-Pengujian-Kualitas.zip` | Arsip laporan, testcase, screenshot, log, raw data, dan skrip; tanpa kredensial akun |
| **Jurnal Referensi** | `references/` | 3 berkas PDF jurnal terakreditasi |

---

## Ringkasan Keselarasan dengan Materi Kuliah (PPT)

### 1. User Acceptance Testing (UAT) & Automation Testing Tools
- **Trias Mutu:** QA fokus pada kepatuhan ISO 29119/25010, QC pada dokumen spesifikasi, Testing pada eksekusi skrip otomasi Apache JMeter & Lighthouse.
- **Siklus UAT:** Terbagi atas *UAT Planning*, *Scenario & Prep*, *Pre & Execution*, dan *Test Completion*.
- **Validasi Ahli Kuantitatif:** Menggunakan rumus:
  $$P = \left( \frac{f}{N} \right) \times 100\%$$
  Menghasilkan skor $P = 91,88\%$ (**Sangat Baik / Valid**) sehingga sistem dinyatakan layak rilis.
- **Pemilihan Tools:** Apache JMeter untuk *Performance & Load Testing*, Google Lighthouse untuk *Automated Web Quality Audit*.
- **Hasil lingkungan ngrok:** JMeter 25 VU menghasilkan 3.359 sampel utama, mean 131,79 ms, P95 255 ms, throughput 37,32 req/s, dan sample success 100%. Lighthouse median Performance 95/100 pada landing dan login; median LCP masing-masing 2.299,54 ms dan 2.295,34 ms.

### 2. Standarisasi Model Pengujian (ISO/IEC/IEEE 29119 & ISO/IEC 25010)
- **Matriks Transformasi Kualitas:** Memetakan karakteristik *Performance Efficiency* (Time Behavior, Throughput), *Reliability*, *Usability*, dan *Functional Correctness* ke dalam ambang batas kelulusan kuantitatif (*Pass/Fail Threshold*).
- Pada skenario ngrok yang dijalankan, endpoint autentikasi memenuhi ambang mean response time $< 2000\text{ ms}$ dan sample success 100%; kedua halaman Lighthouse memenuhi Performance $\ge 85$ dan LCP $\le 2500\text{ ms}$.

### 3. Pengujian Kinerja dan Seni Debugging Terstruktur
- **Dimensi Pengujian Kinerja:** Menerapkan *Timing Testing*, *Stress Testing*, *Volume Testing*, dan *Quality/Reliability Testing*.
- **Alur Debugging:** 1. Eksekusi Test Case $\to$ 2. Pencocokan Indikasi $\to$ 3. Identifikasi & Koreksi $\to$ 4. Regression Testing.
- **Isolasi Masalah (Myers, 1979 - Cause Elimination):** Lonjakan latensi 25 VU pada `/dashboard` (max 4.094 ms) diisolasi bukan karena view rendering melainkan antrian penulisan session file dan kueri relasi database tanpa indeks.
- **Tiga Pertanyaan Van Vleck (1989):** Identifikasi potensi query N+1 pada `/history`, pencegahan stale balance saat caching, dan rekomendasi in-memory session (Redis) sebagai solusi preventif.
