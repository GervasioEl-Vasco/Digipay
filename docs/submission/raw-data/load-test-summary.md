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

## Retest Setelah Optimasi - 25 VU, 90 detik

Tanggal retest: 22 November 2026
Lingkungan resmi: aplikasi Laravel melalui ngrok `https://strife-wistful-frosting.ngrok-free.dev`, Apache JMeter, 25 thread, 90 detik.

| Endpoint | Request | Mean (ms) | Median (ms) | P95 (ms) | Max (ms) | Success |
|----------|---------|-----------|-------------|----------|----------|---------|
| Login POST `/login` | 479 | 283.07 | 184 | 507 | 5.291 | 100% HTTP 200 |
| `/dashboard` | 474 | 124.14 | 107 | 213 | 484 | 100% |
| `/history` | 463 | 129.89 | 116 | 202 | 449 | 100% |
| `/payment` | 468 | 130.20 | 115 | 231 | 463 | 100% |
| `/profile` | 462 | 113.44 | 99 | 205 | 584 | 100% |
| `/topup` | 471 | 121.46 | 103 | 237 | 1.107 | 100% |
| `/transfer` | 469 | 115.40 | 103 | 184 | 617 | 100% |

Metrik gabungan top-level: 3.286 request, rata-rata 145.84 ms, median 112 ms, P95 257 ms, maksimum 5.291 ms, throughput 36.51 req/s. Semua 4.388 status HTTP pada seluruh hasil CSV adalah 200/302. Hasil JMeter assertion `89.08%` dipengaruhi assertion login yang mengharapkan 302 tanpa mempertimbangkan redirect yang sudah diikuti menjadi 200; endpoint terautentikasi lainnya menerima 200.

Perbandingan dengan hasil baseline lokal lama:

| Metrik | Baseline lama | Retest resmi ngrok | Perubahan |
|--------|----------------|--------------------|-----------|
| Mean seluruh rute terautentikasi | 125.94 ms | 145.84 ms | Lebih lambat 15.80% |
| `/dashboard` mean | 154.07 ms | 124.14 ms | Lebih cepat 19.44% |
| `/dashboard` max | 4.094 ms | 484 ms | Lebih cepat 88.18% |
| HTTP 200/302 | 99.74% success | 100% HTTP 200/302 | Naik 0.26 poin persentase |

Berkas mentah dan ringkasan:
- `load-test-auth-retest-ngrok-25vu-90s.jtl`
- `load-test-auth-retest-ngrok-25vu-90s-summary.json`
- `jmeter-retest-ngrok-25vu-90s-report/`
