# Bukti Empiris Temuan DigiPay

Dokumen ini menghubungkan setiap defect dan status triase ke artefak pengujian yang dapat diperiksa. Seluruh angka di bawah berasal dari data mentah/rekap yang sudah tersedia; tidak ada hasil uji baru atau data simulasi yang ditambahkan.

## Batas Interpretasi

- **Severity** menilai besarnya dampak; **priority** menilai urgensi tindak lanjut. Keduanya tidak boleh memakai kategori yang sama dalam satu kolom.
- Angka uji membuktikan hasil pengukuran, bukan otomatis membuktikan tingkat dampak bisnis. Severity dan priority tetap keputusan triase; definisi organisasi/pemilik produk perlu disetujui sebelum dipakai sebagai kebijakan resmi.
- **0 Critical terkonfirmasi** berarti tidak ada temuan Critical dalam bukti/cakupan yang diperiksa. Ini bukan bukti bahwa aplikasi bebas kerentanan, karena uji keamanan menyeluruh tidak dilakukan.
- Median baseline dan median setelahnya tidak sepenuhnya apple-to-apple: baseline landing/login tercatat pada `127.0.0.1`, sedangkan audit berikutnya melalui tunnel ngrok. Status closed di bawah adalah status triase yang tercatat dengan hasil ukur sesudahnya di bawah ambang, bukan bukti kausal bahwa satu perubahan tertentu menjadi penyebab perbaikan.

## Defect dan Bukti Terukur

| ID | Status triase laporan | Bukti aktual | Kesimpulan yang didukung | Artefak yang dapat diperiksa |
|---|---|---|---|---|
| DEF-01 | Severity Minor; priority Medium; ditutup | Baseline Lighthouse landing: LCP median **2.809,28 ms** (5 run), di atas target 2.500 ms. Rekap audit berikutnya: median **2.418,03 ms** (5 run), di bawah target. | Ada miss terhadap target pada baseline dan hasil audit berikutnya memenuhi target. Karena host baseline localhost dan run berikutnya melalui ngrok, selisih tidak membuktikan hubungan sebab-akibat. | `lighthouse/baseline-before-optimization/lighthouse-summary.csv`; `lighthouse/route-coverage-ngrok/summary.csv`; laporan visual landing di `lighthouse/evidence/report-screenshots/`. |
| DEF-02 | Severity Minor; priority Medium; ditutup | Baseline Lighthouse login: LCP median **2.654,01 ms** (5 run), di atas target 2.500 ms. Rekap audit berikutnya: median **2.402,62 ms** (5 run), di bawah target. | Ada miss terhadap target pada baseline dan hasil audit berikutnya memenuhi target. Perbedaan host/lingkungan membatasi klaim perbandingan kausal. | `lighthouse/baseline-before-optimization/lighthouse-summary.csv`; `lighthouse/route-coverage-ngrok/summary.csv`; laporan visual login di `lighthouse/evidence/report-screenshots/`. |
| DEF-03 | Severity Major; priority High; ditutup | CSV historis authenticated 25 VU/90 detik berisi **9.625** sampel; `GET /dashboard` memiliki **1.600** sampel, mean **154,07 ms**, maksimum **4.094 ms**. JMeter ngrok berikutnya: `GET /dashboard` **485** sampel, mean **119,00 ms**, maksimum **321 ms**, **0 gagal**. | Bukti menunjukkan satu lonjakan respons dashboard yang melewati target optimal dan nilai maksimum yang lebih rendah pada run berikutnya. Sampel terbaru tetap berhasil; data ini sendiri tidak menunjukkan outage atau transaksi gagal. Label severity Major adalah hasil triase proyek, bukan keluaran otomatis JMeter. | `jmeter/results/authenticated/historical/load-test-auth-25vu-90s.csv`; `jmeter/results/authenticated/ngrok-2026-11-23/load-test-authenticated-ngrok-25vu-90s.jtl`; screenshot `jmeter/evidence/screenshots/jmeter-authenticated-route-statistics-1.png`. |
| DEF-04 | Severity Minor; priority Medium; terbuka | Median LCP (masing-masing 5 run): dashboard **2.732,56 ms**, transfer **2.590,37 ms**, pembayaran **2.782,66 ms**, dashboard admin **2.592,54 ms**. Semua melampaui target 2.500 ms. | Empat route meleset dari ambang LCP yang ditetapkan; ini bukti temuan performa/usability, bukan bukti server error. | `lighthouse/route-coverage-ngrok/summary.csv`; JSON per route di `lighthouse/route-coverage-ngrok/`; screenshot `user-dashboard-lighthouse-run-5.png`, `user-transfer-lighthouse-run-3.png`, `user-payment-lighthouse-run-4.png`, `admin-dashboard-lighthouse-run-4.png` di `lighthouse/evidence/report-screenshots/`. |
| DEF-05 | Severity Minor; priority Medium; terbuka | Median Accessibility profil **77/100**. JSON profil mencatat audit `label` gagal (3 item), `heading-order` gagal (1 item), dan `color-contrast` gagal (8 item) pada run yang direpresentasikan JSON. Pembayaran: heading order 1 item dan kontras 17 item; admin: heading order 1 item dan kontras 15 item. | Temuan aksesibilitas objektif ada pada profil, pembayaran, dan admin. Jumlah item adalah temuan pada JSON run yang dirujuk, bukan jumlah defect unik dan bukan hitungan seluruh run. | `lighthouse/route-coverage-ngrok/summary.csv`; JSON `user-profile.json`, `user-payment.json`, `admin-dashboard.json`; screenshot `user-profile-lighthouse-run-5.png`, `user-payment-lighthouse-run-4.png`, `admin-dashboard-lighthouse-run-4.png` di `lighthouse/evidence/report-screenshots/`. |

## Bukti Kontrol Akses yang Diperiksa (Bukan Audit Keamanan Menyeluruh)

| Test case | Ekspektasi | Aktual | Hasil |
|---|---:|---:|---|
| FR-05 — baca storage tanpa signed URL | HTTP 403 | HTTP 403 | PASS |
| FR-06 — tulis storage tanpa signed upload URL | HTTP 403 dan tidak membuat file | HTTP 403 dan tidak membuat file | PASS |
| FR-07 — guest membuka dashboard | HTTP 302 ke login | HTTP 302 | PASS |
| FR-17 — user biasa membuka dashboard admin | Akses ditolak (HTTP 302) | HTTP 302 | PASS |

Sumber: `raw-data/functional-route-smoke-ngrok.csv` dan rincian di `raw-data/full-route-test-cases.md`. Empat kasus ini mendukung hasil **4/4 sesuai ekspektasi dalam cakupan uji**. Tidak ada dasar untuk menyimpulkan bahwa seluruh risiko Critical telah diuji.

## Bukti Dimensi Security

| Area | Hasil yang dapat diperiksa | Artefak dan batas interpretasi |
|---|---|---|
| Penolakan akses tanpa hak | **4/4** kasus FR-05/06/07/17 sesuai ekspektasi: storage tanpa signed URL ditolak HTTP 403; guest dan user biasa yang mencoba area terproteksi diarahkan/ditolak HTTP 302. | `raw-data/functional-route-smoke-ngrok.csv`. Ini smoke test kontrol akses untuk kasus yang tercantum, bukan penetration test atau pengujian seluruh endpoint. |
| HTTPS | **44/44** laporan Lighthouse pada **10 URL** mencatat audit `is-on-https` lulus. | JSON di `lighthouse/ngrok/` dan `lighthouse/route-coverage-ngrok/`. HTTPS pada URL ngrok yang diuji tidak membuktikan konfigurasi TLS domain produksi. |
| Header perlindungan browser | Detail audit pada **44/44** laporan menyatakan tidak ada CSP enforcement (`No CSP found in enforcement mode`), tidak ada HSTS (`No HSTS header found`), dan tidak ada frame-control policy (`No frame control policy found`). | JSON Lighthouse yang sama, audit `csp-xss`, `has-hsts`, dan `clickjacking-mitigation`. Skor audit saja dapat tampak lulus karena audit ini bersifat informatif; periksa detail item audit untuk melihat temuan header. Hasil ini merupakan temuan hardening yang perlu ditindaklanjuti, bukan bukti eksploitasi. |

## Bukti Dimensi Usability

| Area | Hasil yang dapat diperiksa | Artefak dan batas interpretasi |
|---|---|---|
| Accessibility | Skor median profil **77/100**. JSON profil memuat item audit terkait label form, urutan heading, dan kontras; temuan terukur DEF-05 dirinci di atas. | `lighthouse/route-coverage-ngrok/summary.csv`, `user-profile.json`, `user-payment.json`, `admin-dashboard.json`, serta screenshot Lighthouse yang disebut pada DEF-05. Jumlah node pada satu report bukan jumlah defect unik. |
| Performa yang memengaruhi pengalaman | LCP median melampaui target 2.500 ms pada dashboard (**2.732,56 ms**), transfer (**2.590,37 ms**), pembayaran (**2.782,66 ms**), dan dashboard admin (**2.592,54 ms**). | `lighthouse/route-coverage-ngrok/summary.csv` dan screenshot report per route yang disebut pada DEF-04. Metrik ini menunjukkan waktu render, bukan hasil survei kepuasan pengguna. |
| Operabilitas mobile | Audit `target-size`, `meta-viewport`, dan `paste-preventing-inputs` masing-masing lulus pada **44/44** laporan dari **10 URL**. | JSON Lighthouse di `lighthouse/ngrok/` dan `lighthouse/route-coverage-ngrok/`. Ini hanya indikator otomatis operabilitas; tidak menggantikan uji usability langsung dengan pengguna. |
| Validasi ahli yang pernah dilaporkan | Dokumen standardisasi mencantumkan skor usability/interface **91,20%**. | `STANDARISASI-PENGUJIAN-DAN-DEBUGGING-DIGIPAY.md`. Berkas instrumen, jawaban responden, dan lembar perhitungan skor 91,20% tidak ditemukan dalam artefak yang diperiksa; karena itu angka tersebut dilaporkan sebagai hasil terdahulu yang belum dapat diverifikasi secara independen, bukan bukti primer. |

## Rekap Kategori yang Tidak Tertukar

### Severity — dampak

| Severity | Jumlah defect unik | Bukti/status dalam laporan |
|---|---:|---|
| Critical | 0 terkonfirmasi | Tidak ada temuan yang memenuhi kategori ini pada bukti yang ditinjau; bukan pernyataan bebas risiko. |
| Major | 1 | DEF-03; hasil historis dan hasil retest tercatat di atas. Label Major adalah klasifikasi triase proyek dan perlu disetujui pemilik produk bila dijadikan standar resmi. |
| Minor | 4 | DEF-01, DEF-02 ditutup; DEF-04, DEF-05 terbuka. |
| Trivial | 0 | Tidak ada defect Trivial terdaftar. |

### Priority — urgensi

| Priority | Jumlah defect unik | Status |
|---|---:|---|
| High | 1 | DEF-03; sudah ditutup, tetap tercatat sebagai prioritas historis. |
| Medium | 4 | DEF-01 dan DEF-02 ditutup; DEF-04 dan DEF-05 terbuka. |
| Low | 0 | Tidak ada. |

Tidak ada kategori **Critical** pada skala priority di laporan ini. Jika template atau dosen memakai satu skala gabungan, gunakan satu taksonomi yang konsisten dan dokumentasikan pemetaannya sebelum mengubah angka rekap.
