# Testing dengan Firefox

## Lighthouse Alternative untuk Firefox

### Option 1: PageSpeed Insights (Paling Mudah)

1. Buka Firefox
2. Kunjungi: https://pagespeed.web.dev/
3. Masukkan URL: `http://127.0.0.1:8000`
4. Klik "Analyze"
5. Tunggu 30-60 detik
6. Lihat hasil (mirip Lighthouse)

### Option 2: Firefox DevTools (Bawaan)

#### Network Analysis
1. Buka Firefox di http://127.0.0.1:8000
2. Tekan `F12` → tab **Network**
3. Refresh halaman (F5)
4. Lihat:
   - Total page load time
   - Size of each resource
   - Response time per request
   - Waterfall chart

#### Performance Analysis
1. Tekan `F12` → tab **Performance**
2. Klik tombol recording (⏺️)
3. Refresh halaman
4. Stop recording
5. Lihat:
   - Flame chart
   - JavaScript execution time
   - Rendering time
   - Layout/Paint metrics

### Option 3: WebPageTest

1. Buka: https://www.webpagetest.org/
2. Masukkan URL: `http://127.0.0.1:8000`
3. Pilih browser: **Firefox**
4. Pilih location: nearest
5. Klik "Start Test"
6. Lihat hasil lengkap

## JMeter dengan Firefox

**JMeter tidak butuh browser apapun!**

JMeter adalah CLI tool yang mengirim HTTP request langsung ke server, jadi:

✅ Bisa pakai Firefox
✅ Bisa pakai Chrome
✅ Bisa tanpa browser sama sekali

### Cara Menjalankan JMeter

```bash
# Pastikan Java terinstall
java -version

# Download JMeter
wget https://downloads.apache.org//jmeter/binaries/apache-jmeter-5.6.3.tgz
tar -xzf apache-jmeter-5.6.3.tgz
cd apache-jmeter-5.6.3/bin

# Jalankan GUI (opsional, butuh Java)
./jmeter

# Jalankan CLI (tanpa GUI, tanpa browser)
./jmeter -n -t test-plan.jmx -l results.jtl
```

### Menggunakan Test Plan yang Sudah Ada

```bash
cd /home/topabasco/Documents/Project/dompet-digital/docs/submission/raw-data

# Jalankan test (tidak butuh browser)
jmeter -n -t digipay-readonly-load-test.jmx -l results.jtl -e -o report/

# Atau gunakan script yang sudah ada
bash load-test-actions.sh
```

## Mendapatkan Cookies dari Firefox (untuk Authenticated Test)

Jika perlu testing authenticated routes:

1. Login di Firefox ke http://127.0.0.1:8000/login
2. Tekan `F12` → tab **Storage** → **Cookies**
3. Copy cookie values:
   - `laravel_session`
   - `XSRF-TOKEN`
4. Paste ke JMeter HTTP Cookie Manager

## Perbandingan Tools

| Tool | Butuh Browser | Support Firefox | Notes |
|------|--------------|-----------------|-------|
| Chrome Lighthouse | Ya (Chrome) | Tidak | Native Chrome only |
| PageSpeed Insights | Tidak (web) | Ya | Web-based, cross-browser |
| Firefox DevTools | Ya (Firefox) | Ya | Native Firefox |
| WebPageTest | Tidak (web) | Ya | Web-based, pilih browser |
| JMeter | Tidak | Ya | CLI tool, browser-agnostic |

## Rekomendasi

### Untuk Lighthouse-style Audit
1. **PageSpeed Insights** (paling mudah, web-based)
2. **Firefox DevTools Performance** (native Firefox)

### Untuk Load Testing
1. **JMeter CLI** (tanpa browser)
2. **JMeter GUI** (opsional, untuk visualisasi)

Browser yang dipakai untuk browsing tidak berpengaruh pada JMeter!
