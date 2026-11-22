#!/usr/bin/env bash
set -euo pipefail

BASE_URL=${BASE_URL:?Set BASE_URL to the DigiPay ngrok URL}
CREDENTIALS_FILE=${CREDENTIALS_FILE:?Set CREDENTIALS_FILE to the local test-account CSV}
HEADER='ngrok-skip-browser-warning: 1'
tmp_dir=$(mktemp -d)
trap 'rm -rf "$tmp_dir"' EXIT

printf 'case_id,method,route,expected_http,actual_http,result\n'
passed=0
failed=0

request() {
    local case_id=$1 method=$2 route=$3 expected=$4 jar=$5
    shift 5
    local actual accept_header=()
    if [[ "$method" != GET ]]; then
        accept_header=(-H 'Accept: application/json')
    fi
    actual=$(curl -sS --max-time 30 -b "$jar" -c "$jar" \
        -H "$HEADER" "${accept_header[@]}" \
        -o /dev/null -w '%{http_code}' -X "$method" "$@" \
        "$BASE_URL$route")
    local result=FAIL
    if [[ "$actual" == "$expected" ]]; then
        result=PASS
        ((passed+=1))
    else
        ((failed+=1))
    fi
    printf '%s,%s,%s,%s,%s,%s\n' "$case_id" "$method" "$route" "$expected" "$actual" "$result"
}

guest_jar="$tmp_dir/guest.cookies"
touch "$guest_jar"
request public-home GET / 200 "$guest_jar"
request guest-login GET /login 200 "$guest_jar"
request guest-register GET /register 200 "$guest_jar"
request health-check GET /up 200 "$guest_jar"
request storage-read-unsigned GET /storage/digipay-smoke-test-not-created 403 "$guest_jar"
storage_probe='storage/app/private/digipay-smoke-test-not-created'
if [[ -e "$storage_probe" ]]; then
    printf 'Refusing storage test because the probe file already exists: %s\n' "$storage_probe" >&2
    exit 1
fi
request storage-write-unsigned PUT /storage/digipay-smoke-test-not-created 403 "$guest_jar"
if [[ -e "$storage_probe" ]]; then
    printf 'Unsigned storage PUT created a file: %s\n' "$storage_probe" >&2
    ((failed+=1))
else
    printf 'Unsigned storage PUT left no file\n' >&2
fi
request unauthenticated-dashboard GET /dashboard 302 "$guest_jar"
request invalid-login POST /login 302 "$guest_jar" \
    --data-urlencode 'email=invalid@example.invalid' --data-urlencode 'password=invalid'
request invalid-registration POST /register 422 "$guest_jar" \
    --data-urlencode 'name=' --data-urlencode 'email=invalid' --data-urlencode 'phone=' \
    --data-urlencode 'password=x' --data-urlencode 'password_confirmation=y'

account_index=0
while IFS=, read -r email password; do
    [[ -z "$email" || "$email" == username ]] && continue
    ((account_index+=1))
    role=user
    if ((account_index > 1)); then
        role=admin
    fi
    jar="$tmp_dir/$role.cookies"
    touch "$jar"

    login_status=$(printf '%s' "$password" | curl -sS --max-time 30 -L -b "$jar" -c "$jar" \
        -H "$HEADER" -H 'Accept: application/json' \
        -H 'Content-Type: application/x-www-form-urlencoded' \
        --data-urlencode "email=$email" --data-urlencode 'password@-' \
        -o /dev/null -w '%{http_code}' "$BASE_URL/login")
    login_result=FAIL
    if [[ "$login_status" == 200 ]]; then
        login_result=PASS
        ((passed+=1))
    else
        ((failed+=1))
    fi
    printf '%s-login,POST,/login,200,%s,%s\n' "$role" "$login_status" "$login_result"

    if [[ "$login_status" != 200 ]]; then
        continue
    fi

    for route in /dashboard /topup /transfer /payment /history /profile; do
        request "$role$(printf '%s' "$route" | tr '/' '-')" GET "$route" 200 "$jar"
    done

    if [[ "$role" == user ]]; then
        request user-admin-forbidden GET /admin/dashboard 302 "$jar"
        request topup-invalid-amount POST /topup 422 "$jar" --data 'amount=0'
        request transfer-lookup-invalid POST /transfer/find-user 422 "$jar" --data ''
        request transfer-lookup-unknown POST /transfer/find-user 404 "$jar" \
            --data-urlencode 'phone=000000000000000'
        request transfer-invalid-amount POST /transfer 422 "$jar" \
            --data-urlencode 'target_phone=000000000000000' --data 'amount=0'
        request payment-unknown-bill POST /payment 422 "$jar" --data 'bill_id=999999999'
        request profile-invalid-update PUT /profile 422 "$jar" --data 'name=&phone='
        csrf=$(curl -sS --max-time 30 -b "$jar" -H "$HEADER" "$BASE_URL/dashboard" |
            grep -oP 'name="_token"\s+value="\K[^"]+' | head -1)
        if [[ -z "$csrf" ]]; then
            printf 'Could not retrieve CSRF token for logout test\n' >&2
            exit 1
        fi
        request logout POST /logout 302 "$jar" --data-urlencode "_token=$csrf"
        request dashboard-after-logout GET /dashboard 302 "$jar"
    else
        request admin-dashboard GET /admin/dashboard 200 "$jar"
    fi
done < "$CREDENTIALS_FILE"

printf '# Passed: %d; failed: %d\n' "$passed" "$failed" >&2
((failed == 0))
