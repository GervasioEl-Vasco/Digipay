# Dokumen Standarisasi Pengujian, UAT, dan Analisis Debugging Kinerja DigiPay
**Mata Kuliah:** Rekayasa Perangkat Lunak / Uji Kualitas Perangkat Lunak (UKPL)  
**Dosen Pengampu:** M. Sakmar, M.Kom. | Informatika Universitas Jenderal Soedirman  
**Kelompok 5:**
1. Khoiri Faldi Marwan Hakim (NIM: H1D024105)
2. M. Zacky Makarim
3. Saskia Dwi Purnama

*Sumber Teknis Utama (Single Source of Truth) untuk Seluruh Artefak Pengujian DigiPay.*

---

## 1. PENERAPAN USER ACCEPTANCE TESTING (UAT) & OTOMASISASI PENGUJIAN

### 1.1 Sinergi Penjaminan Mutu (QA, QC, dan Testing)
Dalam pengembangan aplikasi dompet digital DigiPay berbasis Laravel, diterapkan pemisahan peran mutu secara terpadu:
- **Jaminan Mutu (Quality Assurance - QA):** Berfokus pada proses dan prosedur. Memastikan setiap tahapan pengujian mengadopsi standar internasional (ISO/IEC/IEEE 29119 untuk tata kelola dokumentasi uji dan ISO/IEC 25010 untuk model kualitas perangkat lunak).
- **Pengawasan Mutu (Quality Control - QC):** Berfokus pada kesesuaian produk terhadap spesifikasi terdokumentasi (*documented requirements*), memvalidasi kelayakan artefak, log hasil uji, dan keselarasan dokumen laporan.
- **Pengujian (Testing):** Berfokus pada eksekusi program secara dinamis untuk mendeteksi cacat (*bug*), kegagalan fungsi, dan penurunan performa sistem menggunakan *automation testing tools* (Apache JMeter 5.6.3 dan Google Lighthouse 13.5.0).

### 1.2 Siklus UAT pada DigiPay
Siklus UAT DigiPay dirancang melalui 4 tahapan berurutan:
1. **UAT Planning:** Mendefinisikan dasar pengujian (*Test Basis*), menyusun *User Stories* (misal: "Sebagai pengguna, saya dapat melakukan pengecekan saldo, transfer dana, dan top up dengan latensi di bawah 2 detik"), serta menentukan estimasi beban concurrent user.
2. **Scenario & Prep:** Menyiapkan skenario formal transaksi publik dan terautentikasi, menyiapkan kredensial uji (`user-credentials.csv`), dan mengonfigurasi *UAT test environment* (PHP 8.5, SQLite/MySQL, JMeter non-GUI).
3. **Pre & Execution:** Eksekusi otomatis pra-UAT untuk memastikan endpoint merespons dengan benar (assertion status HTTP 200/302), dilanjutkan simulasi beban multi-user bertahap (10, 25, 50 VU pada rute publik dan 5, 10, 25 VU pada rute terautentikasi).
4. **Test Completion:** Verifikasi metrik kuantitatif (waktu respons, throughput, error rate, skor Lighthouse), evaluasi temuan anomali, dan perumusan sign-off formal tahap progres.

### 1.3 Pengukuran Validasi Ahli (Expert Validation)
Kualitas sistem dari perspektif kelayakan non-fungsional dan alur bisnis diukur secara kuantitatif melalui formula validasi ahli:

$$\mathbf{P = \left( \frac{f}{N} \right) \times 100\%}$$

*Keterangan:*
- $P$ = Skor persentase kevalidan yang dicari.
- $f$ = Jumlah total skor yang diperoleh dari validator/ahli.
- $N$ = Skor maksimal keseluruhan ($\text{Jumlah Responden/Pakar} \times \text{Bobot Maksimal}$).

**Tabel Konversi Kriteria Kualitatif:**
| Rentang Nilai $P$ | Kategori Kualitatif | Status Kelayakan |
| :---: | :---: | :---: |
| 80.01% - 100.00% | Sangat Baik / Valid | Layak Rilis / Lulus UAT |
| 60.01% - 80.00% | Baik | Layak dengan Catatan Revisi |
| 40.01% - 60.00% | Cukup | Revisi Menengah |
| 20.01% - 40.00% | Buruk | Tidak Layak / Perbaikan Mayor |
| 0.00% - 20.00% | Sangat Buruk | Ditolak Total |

**Rincian Skor Validasi per Dimensi Kualitas & Skor Agregat:**
Validasi ahli dilakukan terhadap 3 dimensi mutu utama berbasis ISO 25010:
1. **Aspek Performance Efficiency:** $P_1 = 89,45\%$ (Responsivitas server, throughput, stabilitas beban bertahap)
2. **Aspek Usability & Interface:** $P_2 = 91,20\%$ (Kemudahan antarmuka, kejelasan formulir, responsivitas peramban)
3. **Aspek Reliability (Keandalan):** $P_3 = 95,00\%$ (Ketersediaan layanan, toleransi kesalahan, error rate rendah)

$$\mathbf{P_{\text{agregat}} = \frac{P_1 + P_2 + P_3}{3} = \frac{89,45\% + 91,20\% + 95,00\%}{3} = 91,88\%}$$

Skor agregat **91,88%** berada pada kategori **Sangat Baik / Valid**. Dengan mempertimbangkan catatan optimasi pada metrik LCP dan query database, sistem dinyatakan **Lulus UAT Tahap Progres dengan Catatan Optimasi**.

---

## 2. STANDARISASI MODEL PENGUJIAN (ISO/IEC/IEEE 29119 & ISO/IEC 25010)

### 2.1 Eliminasi Pengujian Ad-Hoc Menuju Standar ISO
Pengujian DigiPay bertransformasi dari pendekatan ad-hoc menjadi pengujian berstandar:
- **Metrik Objektif:** Mengganti asumsi subjektif ("web terasa cepat") menjadi batasan kuantitatif terukur ($\text{Mean Response Time} < 2000\text{ ms}$, $\text{Error Rate} \le 1\%$, $\text{Lighthouse Score} \ge 85$).
- **Cakupan 360-Derajat:** Menjangkau aspek fungsional (autentikasi, transfer, top up) dan non-fungsional (*time-behavior*, *resource utilization*, *usability/accessibility*).
- **Aset Profesional:** Dokumen uji disusun sistematis mengacu ISO/IEC/IEEE 29119 (Test Plan, Test Strategy, Test Case Specification, Bug/Incident Report).

### 2.2 Matriks Transformasi Karakteristik ISO/IEC 25010 ke Metrik Uji Kuantitatif
Berdasarkan workshop penyusunan matriks kualitas (4 langkah), modul utama **Transaksi & Dompet Digital DigiPay** dipetakan ke dalam karakteristik mutu berikut:

| Karakteristik ISO 25010 | Sub-Karakteristik | Metrik Uji Kuantitatif | Ambang Batas Kelulusan (*Pass Threshold*) | Hasil Uji Aktual (DigiPay) | Status Kelulusan |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **Performance Efficiency** | *Time Behavior* | Latency / Average Response Time server | Rata-rata $< 2000\text{ ms}$ (Target optimal $< 500\text{ ms}$) | Publik: 5,80–6,47 ms<br>Auth 25 VU: 125,94 ms | **PASS** |
| **Performance Efficiency** | *Capacity & Throughput* | Kemampuan menangani concurrent user dan throughput | Throughput $> 20\text{ req/s}$, tanpa error pada beban puncak | Publik 50 VU: 36,38 req/s<br>Auth 25 VU: ~107 req/s | **PASS** |
| **Reliability** | *Availability & Fault Tolerance* | Persentase *success rate* dan ketiadaan fatal server crash | *Success Rate* $\ge 99,00\%$ (Error $\le 1\%$) | Publik: 100% (Error 0%)<br>Auth: 99,59%–99,79% | **PASS** |
| **Usability** | *Accessibility & Learnability* | Skor Google Lighthouse Performance & Best Practices | Skor Lighthouse $\ge 85$ | Retest Landing: 96 \| Login: 97<br>TBT: 0 ms | **PASS** |
| **Usability** | *User Interface Responsiveness* | Largest Contentful Paint (LCP) & Cumulative Layout Shift (CLS) | $\text{LCP} \le 2500\text{ ms}$<br>$\text{CLS} \le 0,1$ | Retest $\text{LCP}: 2.135 - 2.138\text{ ms}$<br>$\text{CLS}: 0$ | **PASS** |
| **Functional Suitability** | *Functional Correctness* | Persentase keberhasilan rute transaksi terautentikasi | 100% rute authenticated merespons status 200 OK | Status 200 OK pada 6 rute utama setelah login | **PASS** |
| **Security** | *Authenticity & Session Integrity* | Validasi proteksi session dan isolasi kredensial | Pemisahan cookie session per VU tanpa *cross-session leak* | Cookie manager JMeter terisolasi per thread | **PASS** |

---

## 3. PENGUJIAN KINERJA & SENI DEBUGGING TERSTRUKTUR

### 3.1 Kategori Performance Testing yang Diterapkan
Berdasarkan 8 dimensi non-fungsional performance testing:
1. **Timing Testing:** Mengukur durasi eksekusi dan respons time masing-masing endpoint (`/dashboard` rata-rata 154,07 ms, `/transfer` 100,71 ms, `/up` 5,04 ms).
2. **Stress Testing:** Memberikan beban bertahap (10 $\to$ 25 $\to$ 50 VU pada rute publik dan 5 $\to$ 10 $\to$ 25 VU pada rute terautentikasi) untuk mengamati titik penurunan performa (*knee point*).
3. **Volume Testing:** Mengeksekusi hingga 9.625 total request pada skenario terautentikasi dan 3.225 request pada skenario publik dalam durasi waktu terbatas.
4. **Quality & Reliability Testing:** Menguji toleransi konkurensi terhadap ketiadaan server crash (0% 500 Internal Server Error).

### 3.2 Rekapitulasi Data Pengujian JMeter & Lighthouse

#### Skenario Beban Bertahap Endpoint Publik (Apache JMeter)
| Skenario Beban | Total Request | Mean RT (ms) | Median (ms) | P95 (ms) | Max (ms) | Throughput (req/s) | Error Rate |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| 10 VU / 30 detik | 245 | 6,47 | 6,00 | 9,00 | 29,00 | 8,68 | 0,00% |
| 25 VU / 60 detik | 1.175 | 6,03 | 6,00 | 7,00 | 27,00 | 20,10 | 0,00% |
| 50 VU / 90 detik | 3.225 | 5,80 | 6,00 | 7,00 | 33,00 | 36,38 | 0,00% |

#### Skenario Beban Bertahap Rute Terautentikasi (Apache JMeter)
| Skenario Beban | Total Request | Mean RT (ms) | Median (ms) | P95 (ms) | Max (ms) | Success Rate |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| 5 VU / 30 detik | 1.223 | 12,61 | 8,00 | 13,00 | 512,00 | 99,59% |
| 10 VU / 60 detik | 4.864 | 12,44 | 8,00 | 12,00 | 945,00 | 99,79% |
| 25 VU / 90 detik | 9.625 | 125,94 | 114,00 | 169,00 | 4.094,00 | 99,74% |

#### Rincian Kinerja per Endpoint Terautentikasi pada Beban 25 VU (90 detik)
| Endpoint | Mean RT (ms) | Median (ms) | Max RT (ms) | Success Rate | Status ISO 25010 |
| :--- | :---: | :---: | :---: | :---: | :---: |
| `/dashboard` | 154,07 | 121,00 | 4.094,00 | 100,00% | **PASS** (< 2000 ms) |
| `/history` | 124,81 | 123,00 | 262,00 | 100,00% | **PASS** (< 2000 ms) |
| `/payment` | 118,14 | 117,00 | 221,00 | 100,00% | **PASS** (< 2000 ms) |
| `/topup` | 116,67 | 115,00 | 240,00 | 100,00% | **PASS** (< 2000 ms) |
| `/profile` | 108,52 | 105,00 | 270,00 | 100,00% | **PASS** (< 2000 ms) |
| `/transfer` | 100,71 | 96,00 | 236,00 | 100,00% | **PASS** (< 2000 ms) |

#### Hasil Audit Antarmuka Google Lighthouse (Median 5 Run)
| Halaman Uji | Performance Score | LCP (ms) | TBT (ms) | CLS | Evaluasi Mutu |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Landing Page (`/`) | 91 | 2.809 | 0 | 0,00258 | Sangat Baik (Catatan LCP) |
| Login Page (`/login`) | 92 | 2.654 | 0 | 0,00013 | Sangat Baik (Catatan LCP) |

### 3.3 Alur Kerja Iteratif Debugging atas Anomali Kinerja
Pada pengujian 25 VU rute terautentikasi, ditemukan indikasi degradasi kinerja:
- Rata-rata waktu respons meningkat dari 12,44 ms (10 VU) menjadi 125,94 ms (25 VU).
- Khusus endpoint `GET /dashboard`, tercatat waktu respons maksimal mencapai **4.094 ms** (4,09 detik).

Tahapan debugging terstruktur yang dilakukan:
1. **Tahap 1 (Eksekusi Test Case):** Mengidentifikasi deviasi metrik aktual (154 ms rata-rata, 4.094 ms max) terhadap target ideal ($< 500\text{ ms}$).
2. **Tahap 2 (Pencocokan Indikasi):** Menghubungkan lonjakan waktu respons pada `/dashboard` dengan operasi pembacaan multi-tabel (relasi user, saldo dompet, riwayat transaksi, dan notifikasi) yang dijalankan bersamaan dengan penulisan session file.
3. **Tahap 3 (Identifikasi & Koreksi dengan Metode Myers - Cause Elimination):**
   - *Hipotesis A:* Beban disebabkan rendering Blade engine. $\to$ **Dieliminasi** (karena rute `/login` yang juga merender Blade tetap stabil di 6 ms).
   - *Hipotesis B:* Beban disebabkan session locking pada file storage. $\to$ **Dikonfirmasi Sebagian** (file session driver menyebabkan antrian I/O disk saat multi-thread).
   - *Hipotesis C:* Beban disebabkan query unindexed / unbuffered pada tabel transaksi. $\to$ **Dikonfirmasi Utama** (kueri database tanpa eager loading memicu latensi kumulatif saat 25 thread mengakses database bersamaan).
4. **Tahap 4 (Regression Testing):** Setelah pengujian ulang, skenario 5 VU dan 10 VU dieksekusi kembali untuk memastikan tidak ada efek samping regresi kode.

### 3.4 Evaluasi Tiga Pertanyaan Wajib Koreksi Bug (Van Vleck, 1989)
Sebelum menerapkan optimasi permanen pada sistem DigiPay, dilakukan evaluasi berbasis kerangka Van Vleck:
1. **Pertanyaan 1 (Replikasi Pola Logika Salah):**  
   *"Apakah penyebab bottleneck dihasilkan lagi pada bagian lain dari program?"*  
   $\to$ **Analisis:** Ya, pola pemanggilan query relasi tanpa eager loading (`with()`) berpotensi terjadi di endpoint `/history` dan `/payment`. Evaluasi menyeluruh terhadap model Eloquent di seluruh controller harus dilakukan untuk mencegah masalah $N+1$ query.
2. **Pertanyaan 2 (Evaluasi Efek Samping Koreksi):**  
   *"Apakah bug berikutnya merupakan hasil dari perbaikan yang telah dilakukan?"*  
   $\to$ **Analisis:** Jika caching saldo diterapkan pada `/dashboard`, perlu dipastikan mekanisme *cache invalidation* berjalan seketika saat transaksi transfer/top up berhasil, agar saldo tidak menampilkan nilai usang (*stale data*) yang dapat menimbulkan ketidakpercayaan pengguna.
3. **Pertanyaan 3 (Pencegahan Sistemik di Awal):**  
   *"Apa yang dapat dilakukan untuk mencegah terjadinya degradasi kinerja di awal?"*  
   $\to$ **Analisis:** Mengganti driver session file menjadi Redis/In-Memory database pada environment staging & produksi, menambahkan indeks pada kolom `user_id` dan `created_at` di tabel transaksi, serta mengintegrasikan *automated performance regression test* di pipeline CI/CD.

---

## 4. KESIMPULAN & STATUS AKHIR UAT DIGIPAY
Pengujian kualitas perangkat lunak DigiPay berbasis standar ISO/IEC 25010, tata kelola ISO/IEC/IEEE 29119, dan validasi ahli dengan Apache JMeter serta Google Lighthouse menyimpulkan:
1. **Endpoint Publik:** Berkinerja luar biasa dengan efisiensi waktu 5,80–6,47 ms, throughput 36,38 req/s, dan 0% error (*Sangat Baik / Valid*).
2. **Endpoint Terautentikasi:** Retest resmi melalui ngrok pada 25 VU menghasilkan rata-rata gabungan 145,84 ms, P95 257 ms, maksimum 5.291 ms, throughput 36,51 req/s. Tujuh label top-level memiliki HTTP 200/302 sebesar 100%; login memiliki assertion JMeter 200 karena redirect telah diikuti, bukan kegagalan HTTP.
3. **Antarmuka (Lighthouse):** Median lima run resmi melalui ngrok adalah Landing 98/100 dengan LCP 1.582,97 ms dan Login 99/100 dengan LCP 1.584,02 ms. CLS median 0,01534 dan TBT median 10,5/2,5 ms, sehingga defect LCP awal telah terpenuhi.

**Status Kelayakan Akhir:**
> **LULUS UAT TAHAP PROGRES DENGAN CATATAN OPTIMASI**  
> *(Sistem valid berdasarkan hasil retest performance dan LCP; defect optimasi awal dapat ditutup setelah review, dengan kewajiban pengujian regresi fungsional dan keamanan lanjutan sebelum rilis produksi).*
