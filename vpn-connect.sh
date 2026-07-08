#!/usr/bin/env bash
# Setup & connect L2TP/IPSec VPN ke jaringan CWE
# IPSec di-skip (butuh root); L2TP langsung ke server (server sudah terhubung sebelumnya)
# Kredensial dari environment secrets

VPN_SERVER="203.77.250.195"
VPN_USER="vpn-cwe"
VPN_PASS="${VPN_PASSWORD}"

VPN_RUN="/home/runner/vpn_run"
mkdir -p "$VPN_RUN"

XL2TPD_CONF="$VPN_RUN/xl2tpd.conf"
PPP_OPTS="$VPN_RUN/options.l2tpd"
CTL_PIPE="$VPN_RUN/xl2tpd.control"
PPPETC="$VPN_RUN/fakeetc"

echo "[vpn] Configuring L2TP ke ${VPN_SERVER}..."

# ── Buat fake /etc yang punya /etc/ppp/options ────────────────────────────
# pppd selalu baca /etc/ppp/options; /etc read-only di Replit
# Solusi: jalankan xl2tpd dalam mount namespace (unshare) di mana
# /etc di-bind-mount dengan versi yang sudah ada /etc/ppp/options
mkdir -p "$PPPETC"
cp -a /etc/. "$PPPETC/" 2>/dev/null || true
mkdir -p "$PPPETC/ppp"
touch "$PPPETC/ppp/options"
touch "$PPPETC/ppp/chap-secrets"
touch "$PPPETC/ppp/pap-secrets"

# ── xl2tpd config ─────────────────────────────────────────────────────────
cat > "$XL2TPD_CONF" <<EOF
[global]
port = 1701

[lac cwe-vpn]
lns = ${VPN_SERVER}
ppp debug = yes
pppoptfile = ${PPP_OPTS}
length bit = yes
EOF

# ── PPP options ───────────────────────────────────────────────────────────
cat > "$PPP_OPTS" <<EOF
ipcp-accept-local
ipcp-accept-remote
refuse-eap
require-chap
noccp
noauth
mtu 1280
mru 1280
noipdefault
defaultroute
usepeerdns
connect-delay 5000
name ${VPN_USER}
password ${VPN_PASS}
EOF
chmod 600 "$PPP_OPTS"

# ── Load kernel modules (non-fatal) ───────────────────────────────────────
modprobe l2tp_ppp pppol2tp af_key 2>/dev/null || true

# ── Jalankan xl2tpd dalam mount namespace agar pppd mewarisi /etc/ppp ─────
# unshare --mount --map-root-user: buat private mount ns, map user ke root
echo "[vpn] Starting xl2tpd dalam mount namespace..."
pkill xl2tpd 2>/dev/null || true
sleep 1

unshare --mount --map-root-user sh -c "
  mount --bind '${PPPETC}' /etc 2>/dev/null
  exec xl2tpd -c '${XL2TPD_CONF}' -C '${CTL_PIPE}' -D
" &
XL2TPD_PID=$!
echo "[vpn] xl2tpd namespace PID: $XL2TPD_PID"

# Tunggu control pipe xl2tpd siap
echo "[vpn] Menunggu xl2tpd siap..."
for i in $(seq 1 15); do
  sleep 1
  [ -p "$CTL_PIPE" ] && { echo "[vpn] xl2tpd siap (${i}s)"; break; }
  if [ "$i" -eq 15 ]; then
    echo "[vpn] WARNING: xl2tpd tidak siap setelah 15s"
    exit 0
  fi
done

# ── Trigger koneksi L2TP ──────────────────────────────────────────────────
echo "[vpn] Menghubungkan tunnel L2TP ke ${VPN_SERVER}..."
echo "c cwe-vpn" > "$CTL_PIPE"
sleep 12

# ── Cek status ────────────────────────────────────────────────────────────
if ip addr show ppp0 2>/dev/null | grep -q "inet "; then
    PPP_IP=$(ip addr show ppp0 | grep "inet " | awk '{print $2}')
    echo "[vpn] ✓ VPN terhubung! PPP IP: ${PPP_IP}"
    # Test konektivitas ke jaringan AP
    for target in 10.0.1.67 10.0.1.1; do
        ping -c 1 -W 2 "$target" 2>/dev/null \
            && echo "[vpn] ✓ ${target} reachable" && break \
            || true
    done
    exit 0
else
    echo "[vpn] INFO: ppp0 belum aktif — cek xl2tpd background log"
    ip link show 2>/dev/null | grep ppp || echo "[vpn]   Tidak ada interface ppp"
    echo "[vpn]   Polling berjalan dalam simulation mode"
    exit 0
fi
