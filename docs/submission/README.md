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
| **Artefak JMeter** | `jmeter/` | Folder khusus berisi plans, skrip analisis, hasil, report HTML, log, dan screenshot JMeter; ringkasan ada di `jmeter/RESULTS.md` |
| **Test Plan JMeter (JMX)** | `jmeter/plans/` | Workload GET publik dan authenticated yang aman dibaca |
| **Hasil JMeter publik** | `jmeter/results/public/` | Hasil historis skenario GET publik; data lama ditandai `historical/` |
| **Hasil JMeter authenticated via ngrok** | `jmeter/results/authenticated/ngrok/` | JTL dan ringkasan run 25 VU/90 detik; 3.359 sampel utama, sample success 100% |
| **Report dan bukti JMeter** | `jmeter/reports/`<br>`jmeter/evidence/screenshots/` | Report HTML dan screenshot skenario publik serta breakdown sampler authenticated |
| **Artefak Lighthouse** | `lighthouse/` | JSON audit, ringkasan, ekstensi ngrok, dan bukti screenshot terpisah dari JMeter |
| **Bypass Ngrok untuk Audit Browser** | `lighthouse/tools/ngrok-header-extension/` | Header hanya ditambahkan pada request ke host ngrok; tidak mengganggu request aset pihak ketiga |
| **Raw Data Google Lighthouse** | `lighthouse/ngrok/`<br>`lighthouse/route-coverage-ngrok/` | Lima audit landing/login dan audit sepuluh halaman, termasuk summary CSV |
| **Cakupan Semua Route** | `raw-data/full-route-test-cases.md`<br>`raw-data/functional-route-smoke.sh`<br>`raw-data/functional-route-smoke-ngrok.csv` | 33 skenario untuk route publik, user, admin, storage, validasi form, dan sesi |
| **Rencana Uji Lanjutan Security & Usability** | `Rencana-Uji-Lanjutan-Security-Usability.md`<br>`security-execution-log-template.csv`<br>`usability-observation-log-template.csv`<br>`usability-questionnaire-template.csv` | Protokol staging, matriks kasus, formulir observasi dan kuesioner kosong; belum dieksekusi dan bukan hasil uji baru |
| **Screenshot Semua Halaman UI** | `lighthouse/evidence/page-screenshots/` | 10 screenshot halaman DigiPay yang diaudit |
| **Screenshot hasil Lighthouse per halaman** | `lighthouse/evidence/report-screenshots/` | 10 screenshot report Lighthouse, masing-masing dipasangkan ke route UI; run representatif dipilih dari JSON mentah |
| **Bukti visual OBS-02 (Trust & Safety)** | `lighthouse/evidence/trust-safety-captures/` | Capture seksi Trust & Safety report Lighthouse Landing/Login: temuan CSP, HSTS, frame-control (juga COOP & Trusted Types) yang informatif/unscored |
| **Capture single-run Landing/Login** | `lighthouse/evidence/single-run-captures/` | Report HTML/PNG capture individual (variasi antar-run, OBS-01) |
| **Grafik report HTML JMeter run ngrok** | `jmeter/evidence/screenshots/ngrok-charts/`<br>`jmeter/evidence/screenshots/ngrok-report-pages/` | Enam grafik report HTML (persentil, overview, over-time, thread, hits/s, transactions/s) dan capture halaman penuhnya |
| **Log Eksekusi Pengujian** | `ngrok-test-execution-log.txt` | Perintah, konfigurasi, dan hasil tools |
| **Paket Lampiran Pengujian** | [`../Data_Ukpl.zip`](../Data_Ukpl.zip) | Arsip seluruh berkas submission ini (laporan, testcase, screenshot, log, raw data, skrip); tanpa kredensial akun |
| **Jurnal Referensi** | `references/` | 3 berkas PDF jurnal terakreditasi |

---

## Artefak Pendukung Pengujian

Artefak berikut menyertai hasil uji agar skenario dapat ditelusuri dan bukti hasilnya dapat diperiksa:

### JMeter
- **Test plan (`.jmx`):** [`jmeter/plans/`](jmeter/plans/) berisi workload GET publik dan authenticated melalui ngrok.
- **Hasil mentah:** [`jmeter/results/`](jmeter/results/) berisi JTL untuk run ngrok dan CSV hasil skenario historis; hasil historis dipisahkan dalam folder `historical/`.
- **Report HTML:** [`jmeter/reports/`](jmeter/reports/) berisi dashboard hasil run authenticated.
- **Screenshot:** [`jmeter/evidence/screenshots/`](jmeter/evidence/screenshots/) berisi bukti hasil tiap skenario dan statistik sampler per route; [`jmeter/evidence/screenshots/ngrok-charts/`](jmeter/evidence/screenshots/ngrok-charts/) berisi enam grafik report HTML run ngrok, dan [`jmeter/evidence/screenshots/ngrok-report-pages/`](jmeter/evidence/screenshots/ngrok-report-pages/) berisi capture halaman penuh report HTML.
- **Skrip analisis:** [`jmeter/scripts/`](jmeter/scripts/) berisi skrip untuk mengolah CSV hasil JMeter.
- **Ringkasan dan cara reproduksi:** [`jmeter/RESULTS.md`](jmeter/RESULTS.md) mencatat konfigurasi, metrik, lokasi bukti, dan perintah untuk menjalankan kembali test plan.

### Lighthouse
- **Hasil mentah dan rekap:** [`lighthouse/route-coverage-ngrok/`](lighthouse/route-coverage-ngrok/) berisi JSON audit dan summary CSV untuk sepuluh halaman; [`lighthouse/ngrok/`](lighthouse/ngrok/) berisi run berulang landing dan login.
- **Bukti visual:** [`lighthouse/evidence/page-screenshots/`](lighthouse/evidence/page-screenshots/) berisi tangkapan halaman aplikasi, sedangkan [`lighthouse/evidence/report-screenshots/`](lighthouse/evidence/report-screenshots/) berisi screenshot report Lighthouse.
- **Capture tambahan:** [`lighthouse/evidence/single-run-captures/`](lighthouse/evidence/single-run-captures/) menyimpan report HTML/PNG dari capture individual; [`lighthouse/evidence/trust-safety-captures/`](lighthouse/evidence/trust-safety-captures/) menyimpan bukti visual OBS-02 (seksi Trust & Safety Landing/Login).
- **Tool bantu ngrok:** [`lighthouse/tools/ngrok-header-extension/`](lighthouse/tools/ngrok-header-extension/) berisi ekstensi yang membatasi header bypass peringatan ngrok ke host aplikasi.
- **Dokumentasi artefak:** [`lighthouse/README.md`](lighthouse/README.md) menjelaskan isi folder dan temuan audit.

### Pengujian fungsional dan log
- **Test case dan pemetaan bukti:** [`raw-data/full-route-test-cases.md`](raw-data/full-route-test-cases.md) menjelaskan 33 skenario, hasil, batasan data, serta lokasi screenshot JMeter dan Lighthouse.
- **Skrip dan hasil eksekusi:** [`raw-data/functional-route-smoke.sh`](raw-data/functional-route-smoke.sh), [`raw-data/functional-route-smoke-ngrok.csv`](raw-data/functional-route-smoke-ngrok.csv), dan [`raw-data/functional-route-smoke-ngrok.txt`](raw-data/functional-route-smoke-ngrok.txt).
- **Log konfigurasi dan eksekusi:** [`ngrok-test-execution-log.txt`](ngrok-test-execution-log.txt).

File kredensial yang dibutuhkan test plan authenticated hanya disimpan secara lokal dan tidak dimasukkan ke arsip submission.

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
- Pada skenario ngrok yang dijalankan, endpoint autentikasi memenuhi ambang mean response time $< 2000\text{ ms}$ dan sample success 100%. Skor Performance semua halaman UI memenuhi batas $\ge 85$, tetapi empat halaman tidak memenuhi LCP median $\le 2500\text{ ms}$. Perincian hasil setiap halaman tercatat pada `lighthouse/route-coverage-ngrok/summary.csv`.

### 3. Pengujian Kinerja dan Seni Debugging Terstruktur
- **Dimensi Pengujian Kinerja:** Menerapkan *Timing Testing*, *Stress Testing*, *Volume Testing*, dan *Quality/Reliability Testing*.
- **Alur Debugging:** 1. Eksekusi Test Case $\to$ 2. Pencocokan Indikasi $\to$ 3. Identifikasi & Koreksi $\to$ 4. Regression Testing.
- **Isolasi Masalah (Myers, 1979 - Cause Elimination):** Lonjakan latensi 25 VU pada `/dashboard` (max 4.094 ms) diisolasi bukan karena view rendering melainkan antrian penulisan session file dan kueri relasi database tanpa indeks.
- **Tiga Pertanyaan Van Vleck (1989):** Identifikasi potensi query N+1 pada `/history`, pencegahan stale balance saat caching, dan rekomendasi in-memory session (Redis) sebagai solusi preventif.
