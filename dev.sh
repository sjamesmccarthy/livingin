#!/usr/bin/env bash
# Starts local dev: PHP built-in server.
# Ctrl+C stops it.

set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")"
source ../_dev-https/https.sh || { echo "Missing ../_dev-https (shared HTTPS helper)" >&2; exit 1; }

PHP_HOST="127.0.0.1"
PHP_PORT=8007   # fixed: each site has its own port

cleanup() {
    echo
    echo "Stopping dev server..."
    kill "${PROXY_PID:-}" "${PHP_PID:-}" 2>/dev/null || true
    wait ${PHP_PID:-} 2>/dev/null || true
}
trap cleanup EXIT INT TERM

start_https_proxy "$PHP_PORT"
php "${PHP_HTTPS_FLAGS[@]}" -S "${PHP_HOST}:${INNER_PORT}" -t . router.php &
PHP_PID=$!

echo "PHP server: https://localhost:${PHP_PORT}"
echo "Press Ctrl+C to stop."

wait "$PHP_PID"
