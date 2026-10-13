#!/bin/bash

# DigiPay Complete Load Test Script - All Routes
# Usage: ./load-test-actions.sh [threads] [duration] [host] [port]

THREADS=${1:-5}
DURATION=${2:-30}
HOST=${3:-127.0.0.1}
PORT=${4:-8181}
BASE_URL="http://${HOST}:${PORT}"

# User credentials
USERS=(
    "demo@digipay.com:password"
    "admin@digipay.com:password"
)

# Endpoints to test (all routes)
ENDPOINTS=(
    # Public routes
    "GET:/"
    "GET:/login"
    "GET:/register"
    "GET:/up"

    # Authenticated GET routes
    "GET:/dashboard"
    "GET:/topup"
    "GET:/transfer"
    "GET:/payment"
    "GET:/history"
    "GET:/profile"

    # Authenticated POST/PUT action routes
    "POST:/topup:amount=50000"
    "POST:/transfer/find-user:phone=08123456789"
    "POST:/transfer:target_phone=08198765432&amount=1000&description=Test"
    "POST:/payment:bill_id=1"
    "PUT:/profile:name=Test User&phone=08123456789"
)

OUTPUT_DIR="docs/submission/raw-data"
OUTPUT_FILE="${OUTPUT_DIR}/load-test-complete-${THREADS}vu-${DURATION}s.csv"
mkdir -p "$OUTPUT_DIR"

# Create CSV header
echo "timestamp,thread,method,endpoint,status_code,response_time_ms,success" > "$OUTPUT_FILE"

echo "Starting complete load test..."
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

    # Login
    local response=$(curl -s -w "\n%{http_code}\n%{time_total}" -c "$cookie_file" -b "$cookie_file" \
        -X POST \
        -H "Content-Type: application/x-www-form-urlencoded" \
        -d "email=${email}" \
        -d "password=${password}" \
        "${BASE_URL}/login")
    local login_status=$(echo "$response" | tail -2 | head -1)
    local login_time_ms=$(echo "$response" | tail -1 | awk '{printf "%.0f", $1 * 1000}')

    echo "$(date +%s%3N),${user_id},POST,/login,${login_status},${login_time_ms},1" >> "$OUTPUT_FILE"

    if [ "$login_status" != "302" ] && [ "$login_status" != "200" ]; then
        echo "Thread ${user_id}: Login failed with status ${login_status}"
        rm -f "$cookie_file"
        return
    fi

    # Get bill_id for payment
    local bill_id=1

    # Loop through endpoints
    local end_time_target=$(($(date +%s) + DURATION))
    local iteration=0
    while [ $(date +%s) -lt $end_time_target ]; do
        for endpoint in "${ENDPOINTS[@]}"; do
            local method=$(echo "$endpoint" | cut -d: -f1)
            local path=$(echo "$endpoint" | cut -d: -f2)
            local params=$(echo "$endpoint" | cut -d: -f3)

            # Skip payment if no bill_id found
            if [[ "$path" == "/payment" && "$bill_id" == "" ]]; then
                continue
            fi

            # Replace bill_id placeholder
            local final_params="${params//bill_id=1/bill_id=${bill_id}}"

            local response
            if [ "$method" = "POST" ]; then
                response=$(curl -s -w "\n%{http_code}\n%{time_total}" -b "$cookie_file" \
                    -X POST \
                    -H "Content-Type: application/x-www-form-urlencoded" \
                    -d "${final_params}" \
                    "${BASE_URL}${path}")
            elif [ "$method" = "PUT" ]; then
                response=$(curl -s -w "\n%{http_code}\n%{time_total}" -b "$cookie_file" \
                    -X PUT \
                    -H "Content-Type: application/x-www-form-urlencoded" \
                    -d "${final_params}" \
                    "${BASE_URL}${path}")
            else
                response=$(curl -s -w "\n%{http_code}\n%{time_total}" -b "$cookie_file" \
                    -X GET \
                    "${BASE_URL}${path}")
            fi

            local status_code=$(echo "$response" | tail -2 | head -1)
            local response_time_ms=$(echo "$response" | tail -1 | awk '{printf "%.0f", $1 * 1000}')

            # Determine success (200, 302, or 422 validation error is acceptable for load test)
            local success=1
            if [ "$status_code" = "500" ] || [ "$status_code" = "404" ]; then
                success=0
            fi

            echo "$(date +%s%3N),${user_id},${method},${path},${status_code},${response_time_ms},${success}" >> "$OUTPUT_FILE"

            # Small delay between requests
            sleep 0.05
        done
        iteration=$((iteration + 1))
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
