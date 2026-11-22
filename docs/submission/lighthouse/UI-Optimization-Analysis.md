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

Lighthouse 13.6.0 dijalankan lima kali pada setiap URL. Header `ngrok-skip-browser-warning` digunakan agar browser mengaudit halaman DigiPay, bukan halaman interstitial ngrok:

| Halaman | Performance median | LCP median | CLS median | TBT median | Status ambang LCP |
|---------|--------------------|------------|------------|------------|-------------------|
| Landing `/` | 95/100 | 2.299,54 ms | 0 | 0 ms | LULUS (≤ 2.500 ms) |
| Login `/login` | 95/100 | 2.295,34 ms | 0 | 0 ms | LULUS (≤ 2.500 ms) |

Perbandingan dengan pengukuran awal:

| Halaman | Performance awal | Performance 23 Nov | LCP awal | LCP 23 Nov |
|---------|------------------|--------------------|----------|------------|
| Landing | 91/100 | 95/100 | 2.809,28 ms | 2.299,54 ms |
| Login | 92/100 | 95/100 | 2.654,01 ms | 2.295,34 ms |

Hasil pengujian melalui ngrok memenuhi ambang LCP 2.500 ms untuk kedua halaman. Bukti lima run dan ringkasan tersedia di `lighthouse/ngrok-2026-11-23/`.
