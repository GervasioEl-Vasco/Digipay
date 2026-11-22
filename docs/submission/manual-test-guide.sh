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

echo "2. Artefak Lighthouse yang sudah dijalankan:"
echo "   docs/submission/lighthouse/"
echo "   JSON, ringkasan, ekstensi ngrok, dan screenshot dipisahkan dalam folder masing-masing."
echo ""

echo "3. Test plan JMeter:"
echo "   docs/submission/jmeter/plans/digipay-readonly-load-test.jmx"
echo "   docs/submission/jmeter/plans/digipay-authenticated-load-test.jmx"
echo ""

echo "4. Testing dengan JMeter (GUI):"
echo "   a. Download JMeter dari https://jmeter.apache.org/download_jmeter.cgi"
echo "   b. Jalankan JMeter dengan working directory docs/submission/jmeter"
echo "   c. Buka salah satu test plan dari docs/submission/jmeter/plans/"
echo "   d. Klik Start (▶️)"
echo "   e. Lihat hasil di View Results Tree"
echo ""
echo "   Test plan authenticated membutuhkan raw-data/user-credentials.csv lokal (username,password)."
echo "   Jangan masukkan kredensial asli ke arsip submission."
echo ""

echo "5. Testing dengan JMeter (CLI):"
echo "   cd docs/submission/jmeter"
echo "   jmeter -n -t plans/digipay-readonly-load-test.jmx -l results/public/manual-run.jtl -e -o reports/manual-run"
echo ""

echo "=========================================="
echo "Test Plan yang tersedia:"
echo "=========================================="
ls -lh docs/submission/jmeter/plans/*.jmx
echo ""

echo "=========================================="
echo "Lighthouse reports yang tersedia:"
echo "=========================================="
find docs/submission/lighthouse -type f -name '*.json' -print
echo ""

echo "=========================================="
echo "Hasil JMeter yang tersedia:"
echo "=========================================="
find docs/submission/jmeter/results -type f -print
