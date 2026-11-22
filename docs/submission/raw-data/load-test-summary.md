# DigiPay Load Testing Summary

## Executive Summary

Load testing dilakukan pada endpoint publik DigiPay menggunakan Apache JMeter. Tiga skenario diuji dengan berbagai level concurrent users untuk mengukur performa dan stability aplikasi.

## Test Scenarios

### 1. Pilot Test (10 VU, 30 seconds)
- **Virtual Users:** 10
- **Duration:** 30 seconds
- **Ramp-up:** 10 seconds
- **Total Requests:** 245
- **Success Rate:** 100%

### 2. Moderate Load (25 VU, 60 seconds)
- **Virtual Users:** 25
- **Duration:** 60 seconds
- **Ramp-up:** 10 seconds
- **Total Requests:** 1,175
- **Success Rate:** 100%

### 3. High Load (50 VU, 90 seconds)
- **Virtual Users:** 50
- **Duration:** 90 seconds
- **Ramp-up:** 10 seconds
- **Total Requests:** 3,225
- **Success Rate:** 100%

## Endpoints Tested

1. **Landing Page (GET /)** - Halaman utama aplikasi
2. **Login Page (GET /login)** - Halaman login
3. **Health Check (GET /up)** - Endpoint untuk health check

## Performance Metrics

### Response Time Comparison

| Test Scenario | Avg (ms) | Median (ms) | P90 (ms) | P95 (ms) | Max (ms) |
|---------------|----------|------------|----------|----------|----------|
| 10 VU, 30s    | 6.47     | 6.00       | 8.00     | 9.00     | 29.00    |
| 25 VU, 60s    | 6.03     | 6.00       | 7.00     | 7.00     | 27.00    |
| 50 VU, 90s    | 5.80     | 6.00       | 7.00     | 7.00     | 33.00    |

### Success Rate

Semua test scenarios menunjukkan **100% success rate** tanpa error.

### Throughput

| Test Scenario | Requests/sec | Total Requests |
|---------------|--------------|----------------|
| 10 VU, 30s    | 8.17         | 245            |
| 25 VU, 60s    | 19.58        | 1,175          |
| 50 VU, 90s    | 35.83        | 3,225          |

## Analysis

### Performance Observations

1. **Excellent Response Times:** Rata-rata response time stabil di ~6ms bahkan di 50 concurrent users
2. **No Degradation:** Tidak ada degradasi performa signifikan saat load meningkat
3. **High Reliability:** 100% success rate di semua scenarios
4. **Consistent Performance:** P95 response time konsisten di 7-9ms

### Endpoint Performance

#### Landing Page (GET /)
- Avg response time: 6.21 - 6.93ms
- Menjadi endpoint dengan response time tertinggi karena meng-load full HTML page

#### Login Page (GET /login)
- Avg response time: 6.14 - 6.93ms
- Similar dengan landing page karena sama-sama render full HTML

#### Health Check (GET /up)
- Avg response time: 5.04 - 5.50ms
- Endpoint tercepat karena hanya return sederhana

## Recommendations

### Positive Findings
- Aplikasi sangat responsive dengan response time < 10ms
- Dapat menangani hingga 50 concurrent users tanpa error
- Stable di bawah beban

### Areas for Improvement
1. **Add Authenticated Load Testing:** Test saat ini hanya mencakup endpoint publik. Perlu test untuk endpoint authenticated seperti dashboard, topup, transfer, payment, history, dan profile.
2. **Test with Higher Load:** Test hingga 100+ VU untuk mengetahui breaking point
3. **Test POST Requests:** Test saat ini hanya GET requests. Perlu test untuk actions seperti login POST, topup POST, transfer POST.
4. **Test Database Load:** Perlu test dengan database queries yang lebih kompleks

## Authenticated Load Test Results

### Test Scenarios

#### 1. 5 Virtual Users, 30 seconds
- **Total Requests:** 1,223
- **Login Requests:** 5
- **Success Rate:** 99.59%
- **Avg Response Time:** 12.61ms
- **Median Response Time:** 8.00ms
- **P95 Response Time:** 13.00ms

#### 2. 10 Virtual Users, 60 seconds
- **Total Requests:** 4,864
- **Login Requests:** 10
- **Success Rate:** 99.79%
- **Avg Response Time:** 12.44ms
- **Median Response Time:** 8.00ms
- **P95 Response Time:** 12.00ms

#### 3. 25 Virtual Users, 90 seconds
- **Total Requests:** 9,625
- **Login Requests:** 25
- **Success Rate:** 99.74%
- **Avg Response Time:** 125.94ms
- **Median Response Time:** 114.00ms
- **P95 Response Time:** 169.00ms

### Authenticated Endpoints Tested

1. **Dashboard (GET /dashboard)** - Halaman dashboard utama
2. **TopUp (GET /topup)** - Halaman top-up
3. **Transfer (GET /transfer)** - Halaman transfer
4. **Payment (GET /payment)** - Halaman pembayaran
5. **History (GET /history)** - Riwayat transaksi
6. **Profile (GET /profile)** - Profil pengguna

### Authenticated Endpoint Performance (25 VU, 90s)

| Endpoint | Avg (ms) | Median (ms) | Max (ms) | Success Rate |
|----------|---------|------------|----------|-------------|
| /dashboard | 154.07 | 121.00 | 4094 | 100% |
| /history | 124.81 | 123.00 | 262 | 100% |
| /payment | 118.14 | 117.00 | 221 | 100% |
| /profile | 108.52 | 105.00 | 270 | 100% |
| /topup | 116.67 | 115.00 | 240 | 100% |
| /transfer | 100.71 | 96.00 | 236 | 100% |

### Analysis

#### Performance Observations

1. **Low Load (5-10 VU):** Response time excellent di ~8-12ms
2. **High Load (25 VU):** Response time meningkat signifikan ke ~114-126ms
3. **High Success Rate:** 99.5%+ success rate di semua scenarios
4. **Dashboard is Heaviest:** /dashboard memiliki response time tertinggi karena meng-load data user dan transactions

#### Comparison: Public vs Authenticated

| Load Level | Public Avg (ms) | Authenticated Avg (ms) |
|------------|-----------------|------------------------|
| 5-10 VU     | 6.0-6.5         | 12.4-12.6              |
| 25 VU       | 5.8             | 125.9                  |

Authenticated routes ~2x lebih lambat di low load dan ~20x lebih lambat di high load karena:
- Session management overhead
- Database queries untuk user data
- Rendering lebih kompleks dengan data dinamis

#### Login Performance

Login mengembalikan status 302 (redirect) yang normal, dihitung sebagai "error" dalam script tapi sebenarnya berhasil. Login time:
- 5 VU: ~512ms avg
- 10 VU: ~945ms avg
- 25 VU: ~2220ms avg

Login time meningkat dengan load karena session creation dan database queries.

## Test Setup

### Files Created
- **Test Plan JMeter:** `digipay-authenticated-load-test.jmx`
- **User Credentials:** `user-credentials.csv`
- **Load Test Script:** `load-test-auth.sh`
- **Analysis Script:** `analyze-auth-load-test.py`

### Configuration
- CSRF token disabled untuk `/login` route di `bootstrap/app.php`
- Session driver: file (sebelumnya database tapi ada connection issue)
- Test users: demo@digipay.com, admin@digipay.com

## Conclusion

DigiPay menunjukkan performa yang sangat baik pada endpoint publik dengan response time konsisten di bawah 10ms dan 100% success rate hingga 50 concurrent users.

Authenticated routes juga menunjukkan performa baik di low load (5-10 VU) dengan response time ~12ms, namun mengalami degradasi di high load (25 VU) dengan response time ~126ms. Hal ini wajar karena authenticated routes melibatkan database queries dan session management.

**Recommendations:**
1. Optimize database queries pada authenticated routes
2. Implement caching untuk data yang sering diakses (user profile, balance)
3. Consider connection pooling untuk database
4. Test dengan lebih banyak concurrent users untuk menentukan breaking point
5. Enable CSRF kembali setelah load testing selesai

## Pengujian Terautentikasi melalui Ngrok — 25 VU, 90 detik

Tanggal: 23 November 2026. Target: `https://strife-wistful-frosting.ngrok-free.dev`. Apache JMeter 5.6.3; ramp-up 10 detik; 25 thread; durasi 90 detik. Test plan mengirim header bypass peringatan browser ngrok dan mengharapkan respons login akhir HTTP 200 setelah redirect.

| Endpoint | Sampel utama | Mean (ms) | Median (ms) | P95 (ms) | Max (ms) | Success |
|----------|---------------|-----------|-------------|----------|----------|---------|
| Login POST `/login` | 489 | 204.78 | 174 | 393 | 732 | 100% |
| `/dashboard` | 485 | 119.00 | 100 | 227 | 321 | 100% |
| `/history` | 473 | 127.16 | 109 | 237 | 470 | 100% |
| `/payment` | 479 | 125.20 | 110 | 236 | 436 | 100% |
| `/profile` | 470 | 112.54 | 96 | 203 | 456 | 100% |
| `/topup` | 482 | 117.57 | 99 | 231 | 411 | 100% |
| `/transfer` | 481 | 114.64 | 99 | 200 | 326 | 100% |

Metrik gabungan tujuh sampler utama: 3.359 request, mean 131.79 ms, median 109 ms, P95 255 ms, maksimum 732 ms, throughput 37.32 req/s, dan JMeter sample success 100%. JMeter menyimpan 4.493 sampel termasuk redirect: 3.926 respons HTTP 200 dan 567 respons HTTP 302. Seluruh respons memenuhi alur yang diharapkan.

Hasil sebelumnya dicatat terpisah sebagai data historis. Pengujian melalui ngrok di atas merupakan hasil pengujian saat ini; kondisi jaringan publik dapat membuat latensi berbeda dari pengujian lokal.

Artefak:
- `load-test-authenticated-ngrok-25vu-90s.jtl`
- `load-test-authenticated-ngrok-25vu-90s-summary.json`
- `jmeter-authenticated-ngrok-25vu-90s-report/`

## Cakupan Fungsional Seluruh Route — Ngrok

Inventaris `php artisan route:list` berisi 21 entri route/method. Sebanyak 33 skenario dieksekusi melalui ngrok untuk landing, autentikasi/registrasi, endpoint kesehatan, storage, semua halaman user, semua halaman admin, kontrol akses, validasi input, dan logout. Hasilnya **33/33 lulus**.

Request valid untuk top-up, transfer, pembayaran, perubahan profil, dan upload file tidak dikirim karena dapat mengubah data aktif. Skenario tersebut dibatasi pada validasi input tidak valid; lookup penerima menggunakan kasus invalid/tidak ditemukan. Rincian langkah dan kode respons ada pada `full-route-test-cases.md`; hasil mentah ada pada `functional-route-smoke-ngrok.csv`.

Google Lighthouse juga dijalankan pada sepuluh halaman UI dengan sesi user/admin yang sesuai. Bukti per halaman, hasil mentah, dan screenshot tersedia pada:
- `../lighthouse/route-coverage-ngrok-2026-11-23/`
- `../evidence/screenshots/route-coverage-ngrok-2026-11-23/`

Median LCP melebihi 2.500 ms pada `/dashboard` (2.732,56 ms), `/transfer` (2.590,37 ms), `/payment` (2.782,66 ms), dan `/admin/dashboard` (2.592,54 ms). Seluruh skor Performance median berada pada rentang 91–96; `/profile` memiliki Accessibility 77 akibat temuan label input, urutan heading, dan kontras.
