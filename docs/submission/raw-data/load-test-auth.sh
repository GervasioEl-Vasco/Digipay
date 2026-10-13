#!/bin/bash

# DigiPay Authenticated Load Test Script
# Usage: ./load-test-auth.sh [threads] [duration] [host] [port]

THREADS=${1:-10}
DURATION=${2:-60}
HOST=${3:-127.0.0.1}
PORT=${4:-8181}
BASE_URL="http://${HOST}:${PORT}"

# User credentials (matching user-credentials.csv)
USERS=(
    "demo@digipay.com:password"
    "admin@digipay.com:password"
)

# Endpoints to test
ENDPOINTS=(
    "/dashboard"
    "/topup"
    "/transfer"
    "/payment"
    "/history"
    "/profile"
)

OUTPUT_DIR="docs/submission/raw-data"
OUTPUT_FILE="${OUTPUT_DIR}/load-test-auth-${THREADS}vu-${DURATION}s.csv"
mkdir -p "$OUTPUT_DIR"

# Create CSV header
echo "timestamp,thread,endpoint,status_code,response_time_ms" > "$OUTPUT_FILE"

echo "Starting authenticated load test..."
echo "Threads: $THREADS"
echo "Duration: $DURATION seconds"
echo "Target: $BASE_URL"
echo "Output: $OUTPUT_FILE"

# Function to perform a single user session
run_user_session() {
    local user_id=$1
    local user_idx=$((user_id % ${#USERS[@]}))
    local credentials="${USERS[$user_idx]}"
    local email=$(echo "$credentials" | cut -d: -f1)
    local password=$(echo "$credentials" | cut -d: -f2)
    local cookie_file="/tmp/jmeter-cookie-${user_id}.txt"

    # Login (CSRF disabled for load testing)
    local response=$(curl -s -w "\n%{http_code}\n%{time_total}" -c "$cookie_file" -b "$cookie_file" \
        -X POST \
        -H "Content-Type: application/x-www-form-urlencoded" \
        -d "email=${email}" \
        -d "password=${password}" \
        "${BASE_URL}/login")
    local login_status=$(echo "$response" | tail -2 | head -1)
    local login_time_ms=$(echo "$response" | tail -1 | awk '{printf "%.0f", $1 * 1000}')

    echo "$(date +%s%3N),${user_id},/login,${login_status},${login_time_ms}" >> "$OUTPUT_FILE"

    if [ "$login_status" != "302" ] && [ "$login_status" != "200" ]; then
        echo "Thread ${user_id}: Login failed with status ${login_status}"
        rm -f "$cookie_file"
        return
    fi

    # Loop through endpoints
    local end_time_target=$(($(date +%s) + DURATION))
    while [ $(date +%s) -lt $end_time_target ]; do
        for endpoint in "${ENDPOINTS[@]}"; do
            local response=$(curl -s -w "\n%{http_code}\n%{time_total}" -b "$cookie_file" \
                -L \
                "${BASE_URL}${endpoint}")
            local status_code=$(echo "$response" | tail -2 | head -1)
            local response_time_ms=$(echo "$response" | tail -1 | awk '{printf "%.0f", $1 * 1000}')

            echo "$(date +%s%3N),${user_id},${endpoint},${status_code},${response_time_ms}" >> "$OUTPUT_FILE"

            # Small delay between requests
            sleep 0.1
        done
    done

    rm -f "$cookie_file"
}

# Start threads in background
for ((i=0; i<THREADS; i++)); do
    run_user_session $i &
done

# Wait for all threads to complete
wait

echo "Load test completed. Results saved to: $OUTPUT_FILE"
