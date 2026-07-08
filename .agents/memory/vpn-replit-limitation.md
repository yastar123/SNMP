---
name: Replit VPN limitation
description: L2TP/IPSec VPN tidak bisa berjalan di Replit container karena kernel restrictions.
---

# Replit VPN (L2TP/PPP) Limitation

**Why:** Replit containers tidak expose /dev/ppp dan /dev/net/tun. xl2tpd berhasil konek ke VPN server via L2TP (UDP 1701), tapi pppd gagal karena tidak ada /dev/ppp device node. mknod dan modprobe tidak tersedia (permission denied).

**How to apply:** Kalau project ini perlu SNMP polling ke jaringan 10.0.x.x via VPN, jalankan di VPS/server Linux biasa (bukan Replit). VPN script (vpn-connect.sh) sudah lengkap dan siap pakai di environment yang tepat. Di Replit, SNMP polling otomatis fallback ke simulation mode (data realistis tapi bukan live).

**Workaround di Replit:** Tidak ada bypass kernel device restriction. Satu-satunya opsi adalah deploy ke VPS Linux yang punya akses langsung ke jaringan 10.0.x.x, atau pasang VPN di server yang menjalankan app ini.
