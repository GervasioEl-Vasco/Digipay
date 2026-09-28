# DigiPay — Aplikasi Dompet Digital

DigiPay adalah aplikasi web dompet digital berbasis **Laravel** yang dikembangkan untuk belajar/latihan membuat web dengan fitur pembayaran 

## Fitur Utama

- Registrasi & autentikasi pengguna
- Dashboard saldo dompet
- Transfer antar pengguna
- Top up saldo
- Pembayaran tagihan
- Riwayat transaksi

## Teknologi

- **Backend:** Laravel (PHP 8.x)
- **Database:** MySQL
- **Frontend:** Blade + Vite
- **Testing:** PHPUnit, Apache JMeter, Google Lighthouse

## Cara Menjalankan

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Migrasi database
php artisan migrate --seed

# Jalankan server
php artisan serve
npm run dev
```

## Pengujian Kinerja

Pengujian kinerja dilakukan menggunakan Apache JMeter dan Google Lighthouse. Dokumentasi lengkap tersedia di folder `docs/submission/`.

- **JMeter:** Load test 10, 25, dan 50 virtual users pada endpoint publik
- **Lighthouse:** Audit performa halaman landing dan login

Laporan pengujian: [`docs/submission/pdf/laporan-pengolahan-data.pdf`](docs/submission/pdf/laporan-pengolahan-data.pdf)

## Lisensi

Proyek ini dikembangkan untuk keperluan akademik.
# Digipay
