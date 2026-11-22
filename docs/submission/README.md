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
| **Bypass Ngrok untuk Audit Browser** | `raw-data/ngrok-lighthouse-header-extension/` | Header hanya ditambahkan pada request ke host ngrok; tidak mengganggu request aset pihak ketiga |
| **Hasil Pengujian Ngrok** | `raw-data/load-test-authenticated-ngrok-25vu-90s.jtl`<br>`raw-data/jmeter-authenticated-ngrok-25vu-90s-report/` | Hasil JMeter 25 VU/90 detik, HTTP 200/302, sample success 100% |
| **Bukti hasil JMeter per skenario dan route** | `evidence/screenshots/01-jmeter-dashboard-10vu.png`<br>`02-jmeter-dashboard-25vu.png`<br>`03-jmeter-dashboard-50vu.png`<br>`ngrok-2026-11-23/jmeter-authenticated-route-statistics-1.png`<br>`jmeter-authenticated-route-statistics-2.png` | Screenshot dashboard JMeter untuk beban publik dan tabel sampler lengkap authenticated (login, dashboard, top-up, transfer, pembayaran, riwayat, profil) |
| **Raw Data Google Lighthouse** | `lighthouse/ngrok-2026-11-23/` | Lima audit bersih untuk landing/login dan ringkasan median; audit 10 halaman ada di folder route coverage |
| **Cakupan Semua Route** | `raw-data/full-route-test-cases.md`<br>`raw-data/functional-route-smoke.sh`<br>`raw-data/functional-route-smoke-ngrok.csv` | 33 skenario untuk route publik, user, admin, storage, validasi form, dan sesi |
| **Audit Semua Halaman UI** | `lighthouse/route-coverage-ngrok-2026-11-23/` | Audit Lighthouse per halaman untuk landing, autentikasi, semua modul user, dan admin |
| **Screenshot Semua Halaman UI** | `evidence/screenshots/route-coverage-ngrok-2026-11-23/` | 10 screenshot halaman DigiPay yang diaudit |
| **Screenshot hasil Lighthouse per halaman** | `evidence/screenshots/lighthouse-route-reports-ngrok-2026-11-23/` | 10 screenshot report Lighthouse, masing-masing dipasangkan ke route UI; run representatif dipilih dari JSON mentah |
| **Log Eksekusi Pengujian** | `ngrok-test-execution-log.txt` | Perintah, konfigurasi, dan hasil tools |
| **Paket Lampiran Pengujian** | `DigiPay-Paket-Pengujian-Kualitas.zip` | Arsip laporan, testcase, screenshot, log, raw data, dan skrip; tanpa kredensial akun |
| **Jurnal Referensi** | `references/` | 3 berkas PDF jurnal terakreditasi |

---

## Ringkasan Keselarasan dengan Materi Kuliah (PPT)

### 1. User Acceptance Testing (UAT) & Automation Testing Tools
- **Trias Mutu:** QA fokus pada kepatuhan ISO 29119/25010, QC pada dokumen spesifikasi, Testing pada eksekusi skrip otomasi Apache JMeter & Lighthouse.
- **Siklus UAT:** Terbagi atas *UAT Planning*, *Scenario & Prep*, *Pre & Execution*, dan *Test Completion*.
- **Validasi Ahli Kuantitatif (evaluasi terpisah):** Menggunakan rumus:
  $$P = \left( \frac{f}{N} \right) \times 100\%$$
  Menghasilkan skor $P = 91,88\%$ (**Sangat Baik / Valid**). Skor ini adalah evaluasi ahli, bukan sign-off rilis; hasil eksekusi pengujian pada paket ini masih mencatat temuan LCP dan aksesibilitas terbuka.
- **Pemilihan Tools:** Apache JMeter untuk *Performance & Load Testing*, Google Lighthouse untuk *Automated Web Quality Audit*.
- **Hasil lingkungan ngrok:** JMeter 25 VU menghasilkan 3.359 sampel utama, mean 131,79 ms, P95 255 ms, throughput 37,32 req/s, dan sample success 100%. Lima run Lighthouse yang menggunakan request ngrok terisolasi menghasilkan median Landing 93/100 (LCP 2.418,03 ms) dan Login 95/100 (LCP 2.402,62 ms).
- **Cakupan aplikasi saat ini:** seluruh 21 entri route Laravel ditinjau dan 33 skenario fungsional/akses dieksekusi; seluruhnya lulus. Seluruh 10 halaman UI (publik, autentikasi, modul user, dan admin) memiliki JSON audit dan screenshot.
- **Bukti visual hasil tool:** screenshot report JMeter tersedia untuk setiap skenario beban yang dicantumkan; screenshot report Lighthouse tersedia untuk masing-masing dari 10 halaman. Pemetaan file per tes ada di `raw-data/full-route-test-cases.md`.
- JMeter menjalankan beban berulang pada route publik dan halaman modul user yang aman dibaca; validasi form, kontrol akses admin, storage, dan tindakan yang mengubah saldo/profil tetap dicatat di suite fungsional terpisah, bukan disamakan dengan beban JMeter.
- **Temuan antarmuka:** skor Performance median 91–96 pada 10 halaman. LCP median melampaui 2.500 ms pada dashboard, transfer, pembayaran, dan dashboard admin; skor Accessibility profil 77 dengan temuan label input, urutan heading, dan kontras. Rincian ada di `raw-data/full-route-test-cases.md`.
- Dua capture Lighthouse individual tambahan (bukan median lima run) mencatat Landing 70/LCP 3,9 detik dan Login 90/LCP 2,7 detik; variasi ini disertakan pada artefak HTML/PNG.

### 2. Standarisasi Model Pengujian (ISO/IEC/IEEE 29119 & ISO/IEC 25010)
- **Matriks Transformasi Kualitas:** Memetakan karakteristik *Performance Efficiency* (Time Behavior, Throughput), *Reliability*, *Usability*, dan *Functional Correctness* ke dalam ambang batas kelulusan kuantitatif (*Pass/Fail Threshold*).
- Pada skenario ngrok yang dijalankan, endpoint autentikasi memenuhi ambang mean response time $< 2000\text{ ms}$ dan sample success 100%. Skor Performance semua halaman UI memenuhi batas $\ge 85$, tetapi empat halaman tidak memenuhi LCP median $\le 2500\text{ ms}$. Perincian hasil setiap halaman tercatat pada `lighthouse/route-coverage-ngrok-2026-11-23/summary.csv`.

### 3. Pengujian Kinerja dan Seni Debugging Terstruktur
- **Dimensi Pengujian Kinerja:** Menerapkan *Timing Testing*, *Stress Testing*, *Volume Testing*, dan *Quality/Reliability Testing*.
- **Alur Debugging:** 1. Eksekusi Test Case $\to$ 2. Pencocokan Indikasi $\to$ 3. Identifikasi & Koreksi $\to$ 4. Regression Testing.
- **Isolasi Masalah (Myers, 1979 - Cause Elimination):** Lonjakan latensi 25 VU pada `/dashboard` (max 4.094 ms) diisolasi bukan karena view rendering melainkan antrian penulisan session file dan kueri relasi database tanpa indeks.
- **Tiga Pertanyaan Van Vleck (1989):** Identifikasi potensi query N+1 pada `/history`, pencegahan stale balance saat caching, dan rekomendasi in-memory session (Redis) sebagai solusi preventif.
