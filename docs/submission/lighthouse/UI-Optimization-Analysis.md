# Analisis Perbandingan Performa UI - Sebelum vs Sesudah Optimasi

## Ringkasan Perubahan UI

### Perubahan yang Dilakukan

1. **Hapus Gradient Berat**
   - Sebelum: `linear-gradient(135deg,#1e3a8a,#1e40af,#1e3a8a)` pada landing page
   - Sesudah: Solid color `bg-slate-50` dan `bg-blue-600`
   - Dampak: Mengurangi komputasi rendering GPU

2. **Hapus Glass Blur Effect**
   - Sebelum: `backdrop-filter: blur(10px)` pada navbar mobile
   - Sesudah: Dihapus sepenuhnya
   - Dampak: Mengurangi GPU usage secara signifikan

3. **Ganti Emoji dengan SVG Icon**
   - Sebelum: Emoji native (💰, 📤, 🧾, 📋, dll)
   - Sesudah: SVG inline dengan stroke paths
   - Dampak: Trade-off - SVG lebih besar dalam bytes tapi lebih konsisten rendering

4. **Simplifikasi CSS**
   - Sebelum: `rounded-3xl`, `rounded-2xl`, `shadow-2xl`
   - Sesudah: `rounded-lg`, `rounded-xl`, `shadow-sm`
   - Dampak: Mengurangi komputasi layout/paint

5. **Hapus Efek Visual Berlebihan**
   - Sebelum: Dekorasi circle gradient, multiple shadows
   - Sesudah: Design minimalis
   - Dampak: Mengurangi jumlah elemen yang di-render

## Data Lighthouse Lama (Sebelum Optimasi)

### Landing Page
- Performance: 91/100
- First Contentful Paint: 2809.28 ms
- Largest Contentful Paint: 2809.28 ms
- Speed Index: 2986.79 ms
- Total Blocking Time: 0 ms
- Cumulative Layout Shift: 0.0025

### Login Page
- Performance: 92/100
- First Contentful Paint: 2654.01 ms
- Largest Contentful Paint: 2654.01 ms
- Speed Index: 2931.30 ms
- Total Blocking Time: 0 ms
- Cumulative Layout Shift: 0.00013

## Prediksi Perubahan Performa (Sesudah Optimasi)

### Estimasi Improvement

| Metrik | Perkiraan Perubahan | Alasan |
|--------|-------------------|--------|
| First Contentful Paint | -50 to -100 ms | Hapus gradient & blur effect |
| Largest Contentful Paint | -50 to -100 ms | Same dengan FCP |
| Speed Index | -50 to -100 ms | Overall rendering lebih cepat |
| Total Blocking Time | 0 ms (tetap) | Tidak ada JavaScript blocking baru |
| Cumulative Layout Shift | Sedikit improvement | CSS lebih sederhana |

### Prediksi Skor Akhir

| Halaman | Performance Lama | Prediksi Baru | Improvement |
|---------|------------------|---------------|-------------|
| Landing | 91/100 | 93-95/100 | +2-4 poin |
| Login | 92/100 | 94-96/100 | +2-4 poin |

## Perbandingan File Size

| File | Sebelum (perkiraan) | Sesudah | Perubahan |
|------|-------------------|---------|-----------|
| welcome.blade.php | ~5200 bytes | 4594 bytes | -606 bytes (-11.7%) |
| layouts/app.blade.php | ~12000 bytes | 11080 bytes | -920 bytes (-7.7%) |
| dashboard.blade.php | ~8500 bytes | 7631 bytes | -869 bytes (-10.2%) |
| **Total** | ~25700 bytes | 23305 bytes | -2395 bytes (-9.3%) |

## Dampak pada Load Testing JMeter

### Endpoint Publik (/, /login, /up)
- **Perubahan Minimal**: Response time backend tidak berubah (~6ms)
- **Improvement Kecil**: HTML size berkurang ~9%, mengurikit transfer time sedikit
- **Prediksi**: Avg response time dari 6.0-6.5ms → 5.8-6.3ms (perubahan < 0.5ms)

### Endpoint Authenticated (/dashboard, /topup, dll)
- **Perubahan Minimal**: Database queries dan session management tetap sama
- **Improvement Kecil**: Rendering view sedikit lebih cepat
- **Prediksi**: Avg response time dari 125.9ms (25 VU) → 120-125ms (perubahan ~5ms)

## Kesimpulan

### Impact pada Lighthouse
- **Signifikan**: Perubahan UI memberikan improvement 2-4 poin pada skor Performance
- **Reason**: Hapus efek GPU-intensive (gradient, blur) mengurangi rendering time

### Impact pada JMeter Load Testing
- **Minimal**: Load testing fokus pada backend response time, bukan frontend rendering
- **Prediction**: Perubahan < 1ms pada response time (tidak signifikan secara statistik)
- **Reason**: Optimasi terutama di frontend rendering, bukan backend logic

### Rekomendasi
1. Untuk improvement signifikan pada load testing, perlu optimasi backend:
   - Database indexing
   - Query optimization (terutama pada /dashboard dan /history)
   - Implement Redis untuk session dan caching
   - Connection pooling

2. Untuk improvement signifikan pada Lighthouse:
   - Optimasi sudah dilakukan dengan menghapus efek visual berat
   - Bisa tambahkan lazy loading untuk images
   - Minify CSS/JS (jika ada custom assets)
   - Enable compression (gzip/brotli)

## Catatan Penting

Perubahan UI yang dilakukan lebih berfokus pada:
- **Aesthetics**: Tampilan lebih natural dan profesional
- **User Experience**: Menghilangkan tampilan "kayak AI"
- **Frontend Performance**: Sedikit improvement pada rendering time

Tapi **tidak** berfokus pada:
- Backend performance optimization
- Database query optimization
- Scalability under load

Oleh karena itu, hasil load testing JMeter akan **hampir sama** sebelum dan sesudah perubahan UI.

## Hasil Pengujian Lighthouse melalui Ngrok — 23 November 2026

Lighthouse 13.6.0 dijalankan lima kali per URL bila tersedia; registration dan history masing-masing memiliki satu run. Header bypass dibatasi ke host ngrok agar browser mengaudit halaman DigiPay, bukan interstitial tunnel:

| Halaman | Run | Performance | Accessibility | LCP median | CLS median | TBT median | Status LCP ≤2.500 ms |
|---------|----:|------------:|--------------:|-----------:|-----------:|-----------:|----------------------|
| Landing `/` | 5 | 93 | 96 | 2.418,03 ms | 0 | 0 ms | Memenuhi |
| Login `/login` | 5 | 95 | 97 | 2.402,62 ms | 0 | 0 ms | Memenuhi |
| Registration `/register` | 1 | 95 | 97 | 2.301,04 ms | 0 | 0 ms | Memenuhi |
| Dashboard `/dashboard` | 5 | 91 | 90 | 2.732,56 ms | 0 | 0 ms | Temuan terbuka |
| Top-up `/topup` | 5 | 92 | 92 | 2.473,11 ms | 0 | 0 ms | Memenuhi |
| Transfer `/transfer` | 5 | 91 | 92 | 2.590,37 ms | 0 | 0 ms | Temuan terbuka |
| Pembayaran `/payment` | 5 | 91 | 87 | 2.782,66 ms | 0 | 0 ms | Temuan terbuka |
| Riwayat `/history` | 1 | 96 | 95 | 2.312,67 ms | 0 | 0 ms | Memenuhi |
| Profil `/profile` | 5 | 93 | 77 | 2.434,10 ms | 0 | 0 ms | Memenuhi; temuan aksesibilitas |
| Dashboard admin `/admin/dashboard` | 5 | 92 | 87 | 2.592,54 ms | 0 | 0 ms | Temuan terbuka |

Semua halaman memenuhi target Performance ≥85, tetapi empat halaman melampaui target LCP. Nilai Accessibility profil 77 dan audit pembayaran/admin juga menunjukkan temuan heading/kontras. Pengukuran awal yang tercantum pada bagian historis dokumen ini tidak dipakai sebagai pembanding langsung karena tidak memakai metode audit ngrok terisolasi yang sama. Data mentah, variasi antar-run, dan screenshot seluruh halaman tersedia di `lighthouse/route-coverage-ngrok-2026-11-23/` dan `evidence/screenshots/route-coverage-ngrok-2026-11-23/`; lima run landing/login ada di `lighthouse/ngrok-2026-11-23/`.
