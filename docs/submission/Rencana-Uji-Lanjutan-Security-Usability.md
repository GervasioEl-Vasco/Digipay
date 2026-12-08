# Rencana Uji Lanjutan Security dan Usability DigiPay

## Status dan Tujuan

Paket ini menyiapkan pengujian lanjutan yang dapat dieksekusi dan dicatat. **Belum ada hasil baru yang dijalankan atau dibuat.** Lakukan hanya pada staging DigiPay yang disetujui pemilik sistem, dengan akun/data dummy dan prosedur reset. Jangan menjalankan skenario yang dapat mengubah saldo, transaksi, profil, atau file pada database/storage aktif.

Tujuan:

1. Memperluas bukti kontrol akses untuk guest, pengguna biasa, dan administrator.
2. Menindaklanjuti hasil audit HTTPS/header browser yang tersedia.
3. Mengumpulkan bukti usability langsung dari pengguna tanpa menganggap skor Lighthouse sebagai survei.
4. Menyimpan hasil aktual, temuan, retest, serta persetujuan secara terpisah dari rencana ini.

## A. Prasyarat Sebelum Pengujian

- [ ] Ada persetujuan tertulis pemilik aplikasi dan URL staging yang stabil.
- [ ] Staging memakai database/storage uji yang dapat di-reset; tidak ada data pribadi atau uang sungguhan.
- [ ] Tersedia akun guest, User A, User B, dan admin dengan hak yang telah dikonfirmasi.
- [ ] Ada catatan versi/commit aplikasi, versi framework/database, konfigurasi lingkungan, tanggal, browser/perangkat, dan identitas pelaksana.
- [ ] Pemilik aplikasi menyetujui route dan aksi yang boleh diuji. Hindari pengujian destructive, fuzzing, brute force, load tinggi, atau pemindaian di luar scope.
- [ ] Buat snapshot/reset data sebelum tes dan pastikan cara memulihkannya.
- [ ] Untuk sesi usability, dapatkan persetujuan partisipan; gunakan kode anonim P01, P02, dan seterusnya. Jangan mencatat password, nomor rekening, informasi pribadi, atau rekaman layar tanpa izin.

**Jika satu prasyarat keselamatan atau otorisasi belum terpenuhi, hentikan pengujian. Catat `BLOCKED`, bukan `PASS`.**

## B. Security — Skenario Manual di Staging

Tetapkan expected status/hasil sebelum menjalankan kasus. `302` ke login dan `403` sama-sama dapat menjadi penolakan yang benar, tergantung spesifikasi route. Jangan menganggap satu kode berlaku untuk semua endpoint.

| ID | Skenario dan langkah aman | Ekspektasi | Bukti minimum |
|---|---|---|---|
| SEC-01 | Sebagai guest, buka dashboard pengguna. | Dialihkan ke login atau ditolak sesuai spesifikasi. | URL, status/tujuan redirect, waktu, screenshot yang sudah disamarkan. |
| SEC-02 | Sebagai guest, buka halaman admin. | Dialihkan/ditolak; tidak ada data admin yang tampil. | Status/redirect dan catatan tampilan. |
| SEC-03 | Sebagai User A, buka halaman admin. | Ditolak; tidak ada konten/aksi admin. | Status/redirect dan catatan tampilan. |
| SEC-04 | Login sebagai User A lalu lihat profil, saldo, dan riwayat milik A melalui navigasi normal. | Hanya data fixture milik A yang terlihat. | Akun uji anonim, route, hasil observasi. |
| SEC-05 | Dengan persetujuan pemilik aplikasi, coba akses **satu resource fixture milik User B** melalui route resmi yang memakai ID resource, tanpa mengubah request di luar kebutuhan kasus. | Ditolak/tidak ditemukan; tidak ada data B yang terungkap ke A. | Fixture ID anonim, status, jenis data yang tampak (jangan simpan isi sensitif). |
| SEC-06 | Dari sesi User A, coba akses resource fixture milik A yang sama setelah logout, menggunakan sesi/browser yang sudah logout. | Dialihkan/ditolak; data terproteksi tidak tampil dari cache aplikasi. | Waktu logout, route, status, hasil tampilan. |
| SEC-07 | Ulangi route terproteksi di sesi browser terpisah sebagai User B, lalu verifikasi identitas/fixture yang tampil. | Data tetap terisolasi per akun; tidak tertukar dengan A. | Akun/fixture anonim, route, hasil. |
| SEC-08 | Periksa URL unduhan/unggahan storage tanpa signed URL melalui kasus read-only atau fixture yang disediakan. | Tidak dapat membaca/menulis objek tanpa otorisasi; tidak ada file baru. | URL/path fixture yang disamarkan, status, verifikasi daftar objek sebelum/sesudah. |
| SEC-09 | Audit HTTPS serta header respons pada 10 halaman yang disetujui: CSP enforcement, HSTS, dan frame-control. | HTTPS aktif. Header keamanan mengikuti konfigurasi yang disetujui; catat setiap header yang tidak ada sebagai temuan. | URL staging, waktu, header yang disamarkan, laporan Lighthouse/hasil pemeriksa header. |
| SEC-10 | Pastikan sesi A dan B memakai konteks browser terpisah; logout A dan verifikasi sesi B tidak berubah. | Logout hanya mengakhiri sesi A; sesi B tetap milik B. | Browser/context anonim, waktu, hasil sebelum/sesudah. |
| SEC-11 | Tinjau validasi CSRF pada form perubahan yang telah disetujui tanpa mengirim transaksi nyata. Gunakan hanya fixture yang dapat di-reset dan berhenti sebelum commit bila efek tidak dapat dibatalkan. | Request perubahan tidak diterima tanpa token/sesi yang sah; tidak ada perubahan data tak disengaja. | Jenis form, hasil, verifikasi data tidak berubah. |

### Keputusan per kasus Security

- `PASS`: perilaku aktual memenuhi ekspektasi yang telah disetujui dan ada bukti.
- `FAIL`: perilaku aktual menyimpang dari ekspektasi. Hentikan skenario terkait, laporkan segera ke pemilik aplikasi, jangan lanjut mengeksplorasi dampak.
- `BLOCKED`: akun, route, izin, fixture, atau prasyarat tidak tersedia.
- `NOT RUN`: belum dieksekusi.

Prioritaskan temuan berdasarkan dampak yang dapat dibuktikan. Jangan memberi label “Critical” hanya karena header tidak ada; severity harus ditetapkan bersama pemilik produk berdasarkan konteks dan dampak.

## C. Usability — Sesi Formatif dengan Pengguna

### Rancangan

- Rekrut **5–8 partisipan** yang mewakili calon pengguna untuk menemukan masalah usability formatif; jumlah ini bukan sampel representatif populasi.
- Gunakan staging, perangkat umum yang disepakati, dan data dummy. Jangan meminta peserta menyelesaikan transfer/pembayaran yang benar-benar mengubah data; hentikan pada layar konfirmasi atau gunakan transaksi simulasi yang dapat di-reset.
- Moderator membacakan instruksi yang sama, tidak memberi petunjuk kecuali peserta benar-benar buntu, dan mencatat bantuan yang diberikan.
- Minta persetujuan sebelum observasi/pencatatan. Gunakan kode anonim; hapus atau samarkan data identitas di screenshot.

### Tugas yang diberikan kepada partisipan

| ID | Instruksi untuk peserta | Ukuran keberhasilan |
|---|---|---|
| UX-01 | “Silakan masuk ke akun uji yang diberikan.” | Berhasil login tanpa moderator mengarahkan lokasi kontrol. |
| UX-02 | “Cari tahu saldo dan temukan satu transaksi pada riwayat.” | Menemukan kedua informasi yang diminta dengan benar. |
| UX-03 | “Mulai alur transfer ke penerima uji, lalu berhenti sebelum mengonfirmasi.” | Menemukan penerima yang benar dan mengenali langkah konfirmasi; tidak ada transaksi terkirim. |
| UX-04 | “Cari halaman pembayaran tagihan dan lihat informasi yang diperlukan untuk memulai pembayaran, lalu berhenti.” | Menemukan halaman dan informasi yang diminta; tidak ada pembayaran diproses. |
| UX-05 | “Temukan pengaturan profil. Jangan simpan perubahan.” | Menemukan kontrol profil dan memahami cara kembali tanpa menyimpan. |
| UX-06 (opsional) | “Keluar dari akun, lalu jelaskan bagaimana Anda tahu bahwa sesi sudah berakhir.” | Berhasil logout dan memahami umpan balik/status sesi. |

### Catatan Observasi

Untuk setiap peserta dan tugas, isi: status berhasil/gagal, waktu mulai/selesai, jumlah kesalahan atau jalan buntu, bantuan moderator, komentar peserta, perangkat/browser, dan bukti yang disetujui. Jika peserta berhenti, catat alasan dengan kata-kata anonim; jangan menafsirkan diam sebagai puas.

### Pertanyaan Pasca-Tugas

Gunakan skala 1–5 (1 = sangat tidak setuju, 5 = sangat setuju), ditambah kolom komentar. Ini adalah kuesioner proyek sederhana, **bukan SUS atau instrumen tervalidasi**:

1. Saya dapat menemukan fitur yang saya perlukan.
2. Nama menu dan label mudah dipahami.
3. Saya memahami informasi yang diminta pada formulir.
4. Pesan kesalahan membantu saya memperbaiki input.
5. Saya memahami kapan suatu tindakan akan mengubah data.
6. Tampilan dan teks mudah dibaca pada perangkat yang saya gunakan.
7. Saya merasa yakin sebelum menekan tombol konfirmasi.
8. Bagian mana yang paling membingungkan atau perlu diperbaiki?

Laporkan jumlah responden dan distribusi/median per pertanyaan; jangan mengubah jawaban menjadi persentase “lulus” tanpa aturan analisis yang ditetapkan sebelumnya. Pisahkan hasil observasi tugas dari pendapat peserta.

## D. Syarat Retest dan Penutupan

1. Buat issue untuk setiap temuan; catat severity, priority, pemilik, status, dan bukti aktual secara terpisah.
2. Perbaiki temuan tanpa menghapus data mentah pengujian awal.
3. Ulangi kasus yang gagal dan regresi kasus terkait pada versi yang dicatat.
4. Lampirkan laporan Lighthouse baru untuk kondisi/perangkat yang konsisten, matriks kasus, log hasil terisi, dan perubahan versi.
5. Nyatakan **UAT** hanya jika pemilik proses/pengguna menjalankan skenario bisnis dan memberikan penerimaan/sign-off eksplisit. Sesi UX formatif bukan otomatis UAT.
6. Tetapkan kembali keputusan go-live melalui checklist dan persetujuan pihak yang berwenang.

## E. Formulir Pencatatan

Template kosong untuk diisi setelah eksekusi:

- Security: `security-execution-log-template.csv`
- Observasi UX: `usability-observation-log-template.csv`
- Kuesioner pasca-tugas UX: `usability-questionnaire-template.csv`

Jangan mengisi hasil sebelum tes benar-benar dijalankan. Untuk bukti lama dan keterbatasannya, lihat `Bukti-Empiris-Temuan-DigiPay.md`.
