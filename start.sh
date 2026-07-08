#!/usr/bin/env bash
set -e

APP_DIR="$(cd "$(dirname "$0")" && pwd)"
MYSQL_DATA="/home/runner/mysql_data"
MYSQL_RUN="/home/runner/mysql_run"
MYSQL_SOCK="$MYSQL_RUN/mysql.sock"

echo "[snmp] ── Starting SNMP Monitoring System ──"

# ── 1. Init MySQL data dir if not present ──
if [ ! -d "$MYSQL_DATA/mysql" ]; then
  echo "[snmp] Initialising MySQL data directory..."
  mkdir -p "$MYSQL_DATA" "$MYSQL_RUN"
  mysqld --initialize-insecure \
    --datadir="$MYSQL_DATA" \
    --user="$(whoami)" 2>&1 | grep -v '^\s*$' || true
fi

mkdir -p "$MYSQL_RUN"

# ── 2. Kill any stale MySQL & clean files ──
pkill -f "mysqld" 2>/dev/null || true
sleep 1
rm -f "$MYSQL_SOCK" "$MYSQL_SOCK.lock" "$MYSQL_RUN/mysql.pid" 2>/dev/null || true

# ── 3. Start MySQL in background (use socket) ──
echo "[snmp] Starting MySQL..."
mysqld \
  --datadir="$MYSQL_DATA" \
  --socket="$MYSQL_SOCK" \
  --pid-file="$MYSQL_RUN/mysql.pid" \
  --port=3306 \
  --user="$(whoami)" \
  --log-error="$MYSQL_RUN/mysql.err" \
  --skip-mysqlx \
  > "$MYSQL_RUN/mysqld.out" 2>&1 &

MYSQL_PID=$!
echo "[snmp] MySQL started with PID $MYSQL_PID"

# ── 4. Wait for MySQL socket to be ready ──
echo "[snmp] Waiting for MySQL socket..."
for i in $(seq 1 30); do
  sleep 1
  if [ -S "$MYSQL_SOCK" ]; then
    if mysql --socket="$MYSQL_SOCK" -u root -e "SELECT 1;" 2>/dev/null; then
      echo "[snmp] MySQL ready after ${i}s"
      break
    fi
  fi
  if [ "$i" -eq 30 ]; then
    echo "[snmp] ERROR: MySQL failed to start! Last log:"
    tail -10 "$MYSQL_RUN/mysql.err" || true
    exit 1
  fi
  echo "[snmp] Waiting... ${i}s"
done

# ── 5. Setup database ──
echo "[snmp] Setting up database..."
mysql --socket="$MYSQL_SOCK" -u root 2>/dev/null <<SQL || true
  CREATE DATABASE IF NOT EXISTS snmp_monitoring CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
  FLUSH PRIVILEGES;
SQL

# ── 6. Write .env ──
cd "$APP_DIR"
cat > .env <<EOF
APP_NAME="SNMP Monitoring"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://0.0.0.0:5000

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=snmp_monitoring
DB_USERNAME=root
DB_PASSWORD=
DB_SOCKET=${MYSQL_SOCK}

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120
EOF

# Generate app key if missing
php artisan key:generate --force --quiet

# ── 7. Run migrations ──
echo "[snmp] Running migrations..."
php artisan migrate --force --no-interaction 2>&1

# ── 8. Seed users if empty ──
USER_COUNT=$(mysql --socket="$MYSQL_SOCK" -u root snmp_monitoring \
  -se "SELECT COUNT(*) FROM users;" 2>/dev/null || echo "0")

echo "[snmp] Users in DB: $USER_COUNT"
if [ "$USER_COUNT" = "0" ]; then
  echo "[snmp] Seeding users..."
  php artisan db:seed --class=UserSeeder --force --no-interaction 2>&1
fi

# ── 9. Reseed APs if old demo data detected (192.168.1.x range) ──
OLD_AP=$(mysql --socket="$MYSQL_SOCK" -u root snmp_monitoring \
  -se "SELECT COUNT(*) FROM access_points WHERE ip_address LIKE '192.168.1.%';" 2>/dev/null || echo "0")

AP_COUNT=$(mysql --socket="$MYSQL_SOCK" -u root snmp_monitoring \
  -se "SELECT COUNT(*) FROM access_points;" 2>/dev/null || echo "0")

echo "[snmp] Access points in DB: $AP_COUNT (old demo: $OLD_AP)"
if [ "$OLD_AP" != "0" ] || [ "$AP_COUNT" = "0" ]; then
  echo "[snmp] Reseeding access points with real data..."
  mysql --socket="$MYSQL_SOCK" -u root snmp_monitoring \
    -e "DELETE FROM bandwidth_history; DELETE FROM access_points;" 2>/dev/null || true
  php artisan db:seed --class=AccessPointSeeder --force --no-interaction 2>&1
fi

# ── 10. Connect VPN ──
echo "[snmp] Connecting to CWE VPN..."
bash "$APP_DIR/vpn-connect.sh" 2>&1 || echo "[snmp] VPN setup skipped (simulation mode active)"

# ── 11. Run initial SNMP poll ──
echo "[snmp] Running initial SNMP poll..."
php artisan snmp:poll 2>/dev/null || true

# ── 12. Clear & optimize ──
php artisan config:clear  --quiet
php artisan route:clear   --quiet
php artisan view:clear    --quiet
chmod -R 777 storage bootstrap/cache 2>/dev/null || true

echo "[snmp] ✓ Ready — starting Laravel on 0.0.0.0:5000"
exec php artisan serve --host=0.0.0.0 --port=5000
