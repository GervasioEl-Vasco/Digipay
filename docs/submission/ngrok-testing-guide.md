# Testing dengan Ngrok

## Setup Ngrok untuk Laravel

### 1. Install Ngrok

```bash
# Download ngrok
wget https://bin.equinox.com/c/bNyj1mQVY4c/ngrok-stable-linux-amd64.zip
unzip ngrok-stable-linux-amd64.zip
sudo mv ngrok /usr/local/bin/

# Atau jika sudah ada, pastikan di PATH
which ngrok
```

### 2. Jalankan Laravel Server

```bash
cd /home/topabasco/Documents/Project/dompet-digital
php artisan serve --host=127.0.0.1 --port=8000
```

### 3. Expose dengan Ngrok

Di terminal lain:

```bash
# Expose port 8000
ngrok http 8000

# Atau dengan custom subdomain (perlu akun ngrok free/paid)
ngrok http 8000 --domain=digipay.ngrok-free.app
```

Ngrok akan menampilkan URL seperti:
```
Forwarding  https://xxxx-xx-xx-xx-xx.ngrok-free.app -> http://localhost:8000
```

**Copy URL ini** untuk testing!

## Testing dengan Ngrok URL

### Lighthouse / PageSpeed Insights

1. Dapatkan ngrok URL (contoh: `https://abc123.ngrok-free.app`)
2. Buka PageSpeed Insights: https://pagespeed.web.dev/
3. Masukkan URL ngrok tersebut
4. Klik Analyze
5. Tunggu hasil

### Lighthouse CLI dengan Ngrok

```bash
# Test landing page
npx lighthouse https://abc123.ngrok-free.app/ --output=json --output-html --output-path=./reports/landing-ngrok

# Test login page
npx lighthouse https://abc123.ngrok-free.app/login --output=json --output-html --output-path=./reports/login-ngrok
```

### JMeter dengan Ngrok

Update test plan untuk pakai ngrok URL:

1. Buka JMeter GUI
2. Buka test plan: `digipay-readonly-load-test.jmx`
3. Cari **HTTP Request Defaults**
4. Update:
   - Server Name or IP: `abc123.ngrok-free.app` (ganti dengan ngrok URL kamu)
   - Port Number: `443` (karena https)
   - Protocol: `https`

Atau edit file JMX langsung:
```bash
cd docs/submission/raw-data
sed -i 's/127.0.0.1/abc123.ngrok-free.app/g' digipay-readonly-load-test.jmx
sed -i 's/8000/443/g' digipay-readonly-load-test.jmx
sed -i 's/http/https/g' digipay-readonly-load-test.jmx
```

## Update Laravel Config untuk Ngrok

Ngrok kadang menyebabkan issue dengan:
- APP_URL mismatch
- CSRF token issue
- Session mismatch

### Update .env

```bash
# Dapatkan ngrok URL (tanpa trailing slash)
NGROK_URL=https://abc123.ngrok-free.app

# Update .env
APP_URL=${NGROK_URL}
```

### Update config/app.php (opsional)

```php
// config/app.php
'url' => env('APP_URL', 'http://localhost'),
```

## Script Otomatis Testing dengan Ngrok

Buat script untuk ngrok + testing:

```bash
#!/bin/bash

# Start Laravel server di background
php artisan serve --host=127.0.0.1 --port=8000 &
LARAVEL_PID=$!

# Start ngrok di background dan dapatkan URL
ngrok http 8000 > /dev/null 2>&1 &
NGROK_PID=$!

# Tunggu ngrok ready
sleep 5

# Dapatkan ngrok URL (perlu ngrok API)
# Atau manual copy dari terminal

echo "Ngrok running. Copy URL dari terminal ngrok dan jalankan:"
echo "npx lighthouse <NGROK_URL>/ --output=json --output-html --output-path=./reports/landing"
```

## Tips Ngrok

### URL Stabil (Free vs Paid)

- **Free**: URL berubah setiap restart ngrok
- **Paid**: Bisa pakai custom subdomain yang stabil

### Ngrok untuk Authenticated Testing

Untuk test authenticated routes dengan ngrok:

1. Login di browser dengan ngrok URL
2. Ambil cookies dari DevTools
3. Masukkan ke JMeter HTTP Cookie Manager
4. Jalanakan test

### Ngrok untuk Production-like Testing

Ngrok dengan free account:
- Rate limit: 40 connections per minute
- Session limit: 1 tunnel
- Cocok untuk development/testing

Untuk production testing:
- Gunakan ngrok paid atau hosting VPS

## Troubleshooting

### Ngrok URL Tidak Bisa Diakses

```bash
# Cek ngrok status
curl https://abc123.ngrok-free.app

# Cek Laravel server
curl http://localhost:8000
```

### CSRF Token Issue dengan Ngrok

```bash
# Tambahkan ke .env
SESSION_SECURE_COOKIE=false
```

### Mixed Content Warning

Jika ngrok pakai https tapi app meng-serve http:

```bash
# Force HTTPS di Laravel
# .env
APP_URL=https://abc123.ngrok-free.app
```

## Quick Start

```bash
# Terminal 1: Laravel server
cd /home/topabasco/Documents/Project/dompet-digital
php artisan serve

# Terminal 2: Ngrok
ngrok http 8000

# Copy ngrok URL dari terminal 2

# Terminal 3: Lighthouse
npx lighthouse <NGROK_URL>/ --output=json --output-html --output-path=./reports/landing

# Terminal 4: JMeter (update URL dulu)
cd docs/submission/raw-data
# Update test plan dengan ngrok URL
jmeter -n -t digipay-readonly-load-test.jmx -l results.jtl
```
