# Naskah Presentasi Pengujian Kualitas DigiPay

**Perkiraan durasi:** 7–9 menit  
**Catatan:** Teks dalam tanda kurung siku adalah arahan presenter, bukan untuk dibacakan.

## Slide 1 — Judul dan Pembukaan

[Tampilkan judul laporan]

Assalamu'alaikum warahmatullahi wabarakatuh.

Selamat pagi/siang. Kami dari Kelompok 5 akan mempresentasikan hasil pengujian kualitas perangkat lunak DigiPay. Pengujian ini mengacu pada karakteristik kualitas ISO/IEC 25010 dan dokumentasi proses pengujian ISO/IEC/IEEE 29119. Fokus kami adalah pengujian fungsional dan akses, pengujian beban menggunakan Apache JMeter, serta audit kualitas halaman menggunakan Google Lighthouse.

Anggota kelompok kami adalah Khoiri Faldi Marwan Hakim, M. Zacky Makarim, dan Saskia Dwi Purnama.

## Slide 2 — Tujuan dan Lingkup

Tujuan pengujian adalah melihat apakah fungsi utama aplikasi dapat diakses sesuai peran pengguna, mengamati respons aplikasi ketika menerima beban berulang, dan mengidentifikasi peluang perbaikan pada kualitas halaman.

Pengujian dilakukan melalui URL HTTPS ngrok yang meneruskan koneksi ke aplikasi DigiPay lokal. Inventaris route mencakup 21 entri route dan metode Laravel. Untuk audit Lighthouse, kami menguji sepuluh halaman: landing, login, registrasi, dashboard pengguna, top-up, transfer, pembayaran, riwayat transaksi, profil, dan dashboard admin.

Pengujian dilakukan pada lingkungan dan konfigurasi yang tercatat dalam log. Karena itu, angka performa ini menggambarkan hasil pada lingkungan pengujian tersebut, bukan jaminan yang sama untuk semua jaringan atau kondisi produksi.

## Slide 3 — Metode dan Perangkat Uji

Pengujian fungsional menggunakan 33 skenario yang mencakup halaman publik, autentikasi pengguna dan admin, kontrol akses, validasi input, storage, serta sesi dan logout. Hasilnya dibandingkan dengan respons yang diharapkan untuk masing-masing skenario.

Apache JMeter digunakan untuk mengirim beban berulang. Skenario authenticated yang menjadi hasil utama menggunakan 25 virtual users, ramp-up 10 detik, dan durasi 90 detik. Beban ini mencakup proses login serta halaman dashboard, top-up, transfer, pembayaran, riwayat, dan profil.

Google Lighthouse digunakan untuk mengukur performa dan aksesibilitas halaman. Halaman yang hasilnya dekat atau melewati batas diamati dalam lima run; halaman registrasi dan riwayat memiliki satu run tercatat. Untuk mengakses situs melalui ngrok, header bypass dipasangkan secara terbatas pada host aplikasi.

## Slide 4 — Hasil Pengujian Fungsional

[Tampilkan ringkasan hasil dan contoh testcase]

Dari 33 skenario fungsional dan akses, 33 dinyatakan lulus dan tidak ada yang gagal. Contohnya, halaman publik memberikan respons yang diharapkan, halaman dashboard mengarahkan pengguna yang belum login ke login, pengguna biasa tidak memperoleh akses ke halaman admin, dan input tidak valid menghasilkan respons validasi.

Untuk keamanan data pengujian, kami tidak menjalankan transaksi sukses yang mengubah saldo, tidak menyimpan perubahan profil, dan tidak mengunggah berkas dengan tautan bertanda tangan ke database atau storage aktif. Skenario pada endpoint yang mengubah data dibatasi pada input tidak valid atau permintaan yang seharusnya ditolak. Jadi, hasil 33 lulus ini mencakup skenario yang benar-benar dijalankan, bukan klaim bahwa alur transaksi sukses telah diuji.

## Slide 5 — Hasil JMeter

[Tampilkan screenshot dashboard JMeter dan tabel sampler]

Pada run authenticated melalui ngrok, JMeter mencatat 3.359 sampel utama. Jika sampel redirect ikut dihitung, jumlah totalnya 4.493. Rata-rata waktu respons sampel utama adalah 131,79 milidetik, median 109 milidetik, persentil ke-95 sebesar 255 milidetik, dan throughput 37,32 request per detik.

JMeter melaporkan sample success 100 persen. Angka ini berarti respons sesuai dengan assertions pada test plan: login mengikuti redirect dan berakhir di HTTP 200, sementara halaman authenticated mengembalikan HTTP 200. Respons HTTP 302 yang merupakan redirect normal juga tercatat sebagai respons yang diterima; angka ini tidak berarti setiap jenis fungsi aplikasi telah teruji.

Selain skenario utama, tersedia hasil historis beban GET publik dengan 10, 25, dan 50 virtual users. Hasil historis tersebut dipisahkan dari run authenticated ngrok agar konfigurasi dan konteksnya tidak tercampur.

## Slide 6 — Hasil Lighthouse

[Tampilkan ringkasan median dan screenshot report beberapa halaman]

Audit Lighthouse mencakup sepuluh halaman. Skor Performance median seluruh halaman berada pada rentang 91 sampai 96, sehingga semuanya memenuhi ambang 85. Nilai CLS yang tercatat adalah nol, masih di bawah batas 0,1. Tidak ada error console browser dalam audit yang dilaporkan.

Namun, ada empat halaman dengan median Largest Contentful Paint atau LCP melebihi target 2.500 milidetik: dashboard pengguna 2.733 milidetik, transfer 2.590 milidetik, pembayaran 2.783 milidetik, dan dashboard admin 2.593 milidetik.

Pada aksesibilitas, profil memperoleh skor 77. Temuan yang tercatat mencakup input tanpa label yang memadai, urutan heading, dan kontras warna. Temuan urutan heading dan kontras juga terlihat pada halaman pembayaran dan dashboard admin. Ini menjadi area perbaikan, meskipun skor Performance halaman-halaman tersebut memenuhi batas.

## Slide 7 — Temuan dan Rekomendasi

Berdasarkan hasil tersebut, rekomendasi kami adalah memprioritaskan pemeriksaan elemen terbesar yang memengaruhi LCP pada empat halaman yang melewati batas. Setelah optimasi, pengukuran perlu diulang dengan kondisi yang konsisten agar perbandingannya adil.

Untuk aksesibilitas, perbaikan awal dapat difokuskan pada label input profil, struktur heading yang berurutan, serta kontras teks dan latar. Setelah perubahan, jalankan kembali audit Lighthouse untuk memastikan temuan berkurang dan tidak muncul regresi.

Untuk menguji keberhasilan transaksi, perubahan profil, dan unggah file secara end-to-end, pengujian berikutnya sebaiknya dilakukan pada database dan storage khusus pengujian atau menggunakan mekanisme rollback yang disetujui. Dengan demikian, cakupan dapat ditambah tanpa mengubah data aktif.

## Slide 8 — Kesimpulan dan Penutup

Kesimpulannya, 33 skenario fungsional dan akses yang dijalankan lulus. Pada beban authenticated 25 virtual users selama 90 detik, JMeter mencatat sample success 100 persen dengan rata-rata waktu respons 131,79 milidetik dan P95 255 milidetik. Audit Lighthouse menunjukkan semua halaman memenuhi ambang skor Performance dan CLS, tetapi empat halaman masih melewati target median LCP dan profil memiliki temuan aksesibilitas.

Dengan demikian, hasil pengujian memberikan gambaran terukur tentang bagian yang sudah memenuhi kriteria dan bagian yang masih perlu ditingkatkan. Bukti pendukung—test case, hasil mentah, report, screenshot, dan log—tersedia dalam paket submission dan dipisahkan berdasarkan jenis alat.

Demikian presentasi dari kami. Terima kasih atas perhatian Bapak/Ibu dan teman-teman. Kami siap menerima pertanyaan.

Wassalamu'alaikum warahmatullahi wabarakatuh.

## Jawaban Singkat untuk Pertanyaan yang Mungkin Muncul

**Mengapa transaksi sukses tidak dijalankan?**  
Pengujian dilakukan terhadap lingkungan yang terhubung ke data aktif. Untuk mencegah perubahan saldo atau data pengguna, skenario mutation dibatasi pada validasi input dan penolakan akses. Transaksi sukses sebaiknya diuji pada database dan storage khusus pengujian.

**Apa arti sample success 100 persen di JMeter?**  
Artinya seluruh sampel pada workload tersebut memenuhi assertions yang disetel di test plan. Run ini menguji login dan pemuatan halaman dengan request aman; bukan seluruh skenario fungsional, bukan transaksi sukses, dan bukan bukti bahwa aplikasi bebas defect.

**Mengapa LCP yang melewati target tetap perlu diperhatikan jika skor Performance lulus?**  
Skor Performance merupakan gabungan beberapa metrik. Sebuah halaman dapat memperoleh skor gabungan di atas ambang, tetapi metrik LCP spesifiknya tetap melewati batas yang ditetapkan. Karena itu keduanya dilaporkan secara terpisah.

**Apakah semua angka Lighthouse berasal dari lima run?**  
Tidak. Beberapa halaman yang terlihat dekat atau melewati ambang diuji lima kali, sedangkan registrasi dan riwayat transaksi memiliki satu run yang tercatat. Laporan menampilkan jumlah run per halaman agar hasilnya tidak disalahartikan sebagai median lima run untuk semuanya.
