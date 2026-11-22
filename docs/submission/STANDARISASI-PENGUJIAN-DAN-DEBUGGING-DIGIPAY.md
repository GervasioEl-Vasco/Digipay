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
| **Performance Efficiency** | *Time Behavior* | Latency / Average Response Time server | Rata-rata $< 2000\text{ ms}$ (Target optimal $< 500\text{ ms}$) | Pengujian ngrok 25 VU: mean 131,79 ms; dashboard 119,00 ms | **PASS** |
| **Performance Efficiency** | *Capacity & Throughput* | Kemampuan menangani concurrent user dan throughput | Throughput $> 20\text{ req/s}$, tanpa error pada beban puncak | Pengujian ngrok 25 VU: 37,32 req/s; sample success 100% | **PASS** |
| **Reliability** | *Availability & Fault Tolerance* | Persentase *success rate* dan ketiadaan fatal server crash | *Success Rate* $\ge 99,00\%$ (Error $\le 1\%$) | Pengujian ngrok: JMeter sample success 100%; HTTP 200/302 | **PASS** |
| **Usability** | *Accessibility & Learnability* | Skor Google Lighthouse Performance & Best Practices | Skor Lighthouse $\ge 85$ | Lighthouse ngrok: Landing 95 \| Login 95<br>TBT median 0 ms | **PASS** |
| **Usability** | *User Interface Responsiveness* | Largest Contentful Paint (LCP) & Cumulative Layout Shift (CLS) | $\text{LCP} \le 2500\text{ ms}$<br>$\text{CLS} \le 0,1$ | Lighthouse ngrok LCP: 2.299,54–2.295,34 ms<br>CLS median: 0 | **PASS** |
| **Functional Suitability** | *Functional Correctness* | Persentase keberhasilan rute transaksi terautentikasi | 100% rute authenticated merespons status 200 OK | Status 200 OK pada 6 rute utama setelah login | **PASS** |
| **Security** | *Authenticity & Session Integrity* | Konfigurasi pemisahan cookie session per VU | Cookie terpisah per thread; validasi lintas-akun perlu bukti tambahan | Cookie Manager JMeter dikonfigurasi per thread | **PASS BERSYARAT** |

---

## 3. PENGUJIAN KINERJA & SENI DEBUGGING TERSTRUKTUR

### 3.1 Kategori Performance Testing yang Diterapkan
Berdasarkan 8 dimensi non-fungsional performance testing:
1. **Timing Testing:** Mengukur durasi eksekusi dan respons time tiap endpoint. Data historis mencatat `/dashboard` 154,07 ms; pengujian ngrok saat ini mencatat mean `/dashboard` 119,00 ms.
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
| 25 VU / 90 detik — data historis | 9.625 | 125,94 | 114,00 | 169,00 | 4.094,00 | 99,74% |
| 25 VU / 90 detik — ngrok 23 Nov | 3.359 | 131,79 | 109,00 | 255,00 | 732,00 | 100,00% |

#### Rincian Kinerja per Endpoint Terautentikasi pada Beban 25 VU (90 detik)
| Endpoint | Mean RT (ms) | Median (ms) | Max RT (ms) | Success Rate | Status ISO 25010 |
| :--- | :---: | :---: | :---: | :---: | :---: |
| `/dashboard` | 154,07 | 121,00 | 4.094,00 | 100,00% | **PASS** (< 2000 ms) |
| `/history` | 124,81 | 123,00 | 262,00 | 100,00% | **PASS** (< 2000 ms) |
| `/payment` | 118,14 | 117,00 | 221,00 | 100,00% | **PASS** (< 2000 ms) |
| `/topup` | 116,67 | 115,00 | 240,00 | 100,00% | **PASS** (< 2000 ms) |
| `/profile` | 108,52 | 105,00 | 270,00 | 100,00% | **PASS** (< 2000 ms) |
| `/transfer` | 100,71 | 96,00 | 236,00 | 100,00% | **PASS** (< 2000 ms) |

#### Pengujian melalui Ngrok, 25 VU / 90 detik (23 November 2026)
| Endpoint | Sampel | Mean (ms) | P95 (ms) | Max (ms) | Success |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Login POST `/login` | 489 | 204,78 | 393 | 732 | 100% |
| `/dashboard` | 485 | 119,00 | 227 | 321 | 100% |
| `/history` | 473 | 127,16 | 237 | 470 | 100% |
| `/payment` | 479 | 125,20 | 236 | 436 | 100% |
| `/profile` | 470 | 112,54 | 203 | 456 | 100% |
| `/topup` | 482 | 117,57 | 231 | 411 | 100% |
| `/transfer` | 481 | 114,64 | 200 | 326 | 100% |

Pengujian menghasilkan 3.359 sampel top-level, mean 131,79 ms, median 109 ms, P95 255 ms, maksimum 732 ms, throughput 37,32 req/s. Seluruh 4.493 sampel termasuk redirect berhasil.

#### Hasil Audit Antarmuka Google Lighthouse (Median 5 Run)
| Halaman Uji | Performance Score | LCP (ms) | TBT (ms) | CLS | Evaluasi Mutu |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Landing Page (`/`) — ngrok 23 Nov | 95 | 2.299,54 | 0 | 0 | Lulus ambang |
| Login Page (`/login`) — ngrok 23 Nov | 95 | 2.295,34 | 0 | 0 | Lulus ambang |

### 3.3 Analisis Anomali Kinerja
Data pengujian awal 25 VU menunjukkan indikasi lonjakan kinerja:
- Rata-rata waktu respons meningkat dari 12,44 ms (10 VU) menjadi 125,94 ms (25 VU).
- Khusus endpoint `GET /dashboard`, tercatat waktu respons maksimal mencapai **4.094 ms** (4,09 detik).

Tahapan debugging terstruktur yang dilakukan:
1. **Tahap 1 (Eksekusi Test Case):** Data pengujian awal mencatat mean dashboard 154 ms dan maksimum 4.094 ms terhadap target optimal $< 500\text{ ms}$.
2. **Tahap 2 (Pencocokan Indikasi):** Penulisan session file dan kueri transaksi dicatat sebagai hipotesis berdasarkan konfigurasi dan jalur akses aplikasi.
3. **Tahap 3 (Identifikasi & Koreksi dengan Metode Myers - Cause Elimination):** Indeks transaksi dan cache agregasi dashboard telah diterapkan. Pengukuran ngrok berikutnya mencatat dashboard mean 119 ms dan maksimum 321 ms. Tanpa profiling terpisah, hasil ini menunjukkan peningkatan namun tidak membuktikan satu akar penyebab tunggal.
4. **Tahap 4 (Regression Testing):** Skenario autentikasi 5 dan 10 VU merupakan data terdahulu; eksekusi regresi baru pada beban tersebut masih direkomendasikan setelah perubahan kode.

### 3.4 Evaluasi Tiga Pertanyaan Wajib Koreksi Bug (Van Vleck, 1989)
Evaluasi koreksi bug menggunakan kerangka Van Vleck:
1. **Pertanyaan 1 (Replikasi Pola Logika Salah):**  
   *"Apakah penyebab bottleneck dihasilkan lagi pada bagian lain dari program?"*  
   $\to$ **Analisis:** Pola pemanggilan query relasi pada `/history` dan `/payment` tetap perlu diperiksa melalui profiling untuk memastikan tidak terjadi masalah $N+1$.
2. **Pertanyaan 2 (Evaluasi Efek Samping Koreksi):**  
   *"Apakah bug berikutnya merupakan hasil dari perbaikan yang telah dilakukan?"*  
   $\to$ **Analisis:** Cache agregasi dashboard telah diterapkan dan diinvalidasi saat transfer, top-up, serta pembayaran. Regression test nilai saldo setelah setiap mutasi tetap perlu dilakukan.
3. **Pertanyaan 3 (Pencegahan Sistemik di Awal):**  
   *"Apa yang dapat dilakukan untuk mencegah terjadinya degradasi kinerja di awal?"*  
   $\to$ **Analisis:** Indeks `user_id/type` dan `user_id/created_at` telah ditambahkan. Session saat ini masih menggunakan file; Redis dapat dievaluasi untuk staging/produksi, disertai automated performance regression test di pipeline CI/CD.

---

## 4. KESIMPULAN & STATUS AKHIR UAT DIGIPAY
Pengujian kualitas perangkat lunak DigiPay berbasis standar ISO/IEC 25010, tata kelola ISO/IEC/IEEE 29119, dan validasi ahli dengan Apache JMeter serta Google Lighthouse menyimpulkan:
1. **Endpoint Publik:** Berkinerja luar biasa dengan efisiensi waktu 5,80–6,47 ms, throughput 36,38 req/s, dan 0% error (*Sangat Baik / Valid*).
2. **Endpoint Terautentikasi:** Pengujian melalui ngrok pada 25 VU menghasilkan mean gabungan 131,79 ms, P95 255 ms, maksimum 732 ms, throughput 37,32 req/s, dan sample success 100%.
3. **Antarmuka (Lighthouse):** Median lima run melalui ngrok adalah Landing 95/100 dengan LCP 2.299,54 ms dan Login 95/100 dengan LCP 2.295,34 ms. Kedua halaman memenuhi ambang LCP 2.500 ms.

**Status Kelayakan Akhir:**
> **LULUS UAT TAHAP PROGRES DENGAN CATATAN OPTIMASI**  
> *(Sistem memenuhi ambang kinerja dan LCP pada lingkungan uji ngrok. Pengujian fungsional end-to-end dan keamanan lanjutan tetap diperlukan sebelum rilis produksi).*
