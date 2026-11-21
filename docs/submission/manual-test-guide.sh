#!/bin/bash

# Manual Testing Guide Script untuk DigiPay
# Usage: bash manual-test-guide.sh

echo "=========================================="
echo "DigiPay Manual Testing Guide"
echo "=========================================="
echo ""

echo "1. Pastikan Laravel server berjalan:"
echo "   php artisan serve"
echo ""

echo "2. Testing dengan Lighthouse (Chrome DevTools):"
echo "   a. Buka Chrome di http://127.0.0.1:8000"
echo "   b. Tekan F12 untuk buka DevTools"
echo "   c. Pilih tab Lighthouse (icon 🚀)"
echo "   d. Klik 'Analyze page load'"
echo "   e. Tunggu 30-60 detik"
echo ""

echo "3. Testing dengan Lighthouse CLI:"
echo "   npx lighthouse http://127.0.0.1:8000/ --output=json --output-html --output-path=./reports/landing"
echo "   npx lighthouse http://127.0.0.1:8000/login --output=json --output-html --output-path=./reports/login"
echo ""

echo "4. Testing dengan JMeter (GUI):"
echo "   a. Download JMeter dari https://jmeter.apache.org/download_jmeter.cgi"
echo "   b. Extract dan jalankan: cd apache-jmeter-5.x/bin && ./jmeter"
echo "   c. Buka test plan: docs/submission/raw-data/digipay-readonly-load-test.jmx"
echo "   d. Klik Start (▶️)"
echo "   e. Lihat hasil di View Results Tree"
echo ""

echo "5. Testing dengan JMeter (CLI):"
echo "   cd docs/submission/raw-data"
echo "   jmeter -n -t digipay-readonly-load-test.jmx -l results.jtl -e -o report/"
echo ""

echo "6. Script yang sudah tersedia:"
echo "   cd docs/submission/raw-data"
echo "   bash load-test-actions.sh       # Load test publik"
echo "   bash load-test-auth.sh          # Load test authenticated"
echo ""

echo "=========================================="
echo "Test Plan yang tersedia:"
echo "=========================================="
ls -lh docs/submission/raw-data/*.jmx
echo ""

echo "=========================================="
echo "Lighthouse reports yang tersedia:"
echo "=========================================="
ls -lh docs/submission/lighthouse/*.json
echo ""

echo "=========================================="
echo "Raw data JMeter yang tersedia:"
echo "=========================================="
ls -lh docs/submission/raw-data/*.csv
