# SNMP Monitoring — WiFi Access Point

## Project Overview

Sistem monitoring jaringan WiFi berbasis SNMP untuk memantau Access Point secara real-time.

**Stack:** Laravel 11 + MySQL 8 + Bootstrap 5 + Chart.js

## Features (Modules)

### Modul 1 — Dashboard Monitoring
- Statistik real-time: Total AP, Online/Offline, Client Aktif
- Bandwidth summary: Hari ini / Minggu ini / Bulan ini
- Chart trafik bandwidth per jam
- Donut chart status AP
- Tabel status semua Access Point (auto-refresh setiap 30 detik)

### Modul 2 — Manajemen Access Point
- CRUD perangkat Access Point
- Konfigurasi SNMP (community, versi v1/v2c/v3, port, OID)
- Aktifkan/nonaktifkan monitoring per AP
- Manual poll SNMP
- Detail view dengan chart bandwidth dan riwayat polling

### Modul 3 — Manajemen Administrator
- Dua peran: Super Admin (akses penuh), Administrator (dashboard saja)
- Kelola akun: tambah, edit, hapus, bekukan/aktifkan
- Tidak bisa hapus/bekukan akun sendiri

### Modul 4 — Log Aktivitas
- Rekam jejak semua aksi user (login, logout, CRUD)
- Filter by aksi, tanggal, pencarian teks
- Bersihkan log lama

## Demo Accounts

| Username    | Password  | Peran       |
|-------------|-----------|-------------|
| super_admin | admin123  | Super Admin |
| admin_budi  | budi123   | Administrator |
| admin_sari  | sari123   | Administrator |
| admin_riko  | riko123   | Dibekukan   |

## Architecture

```
app/
  Http/Controllers/    — AuthController, DashboardController, AccessPointController, AdminController, LogController
  Http/Middleware/     — CheckRole (role-based access)
  Models/              — User, AccessPoint, BandwidthHistory, ActivityLog
  Services/            — SnmpPoller (SNMP polling + simulation mode)
  Console/Commands/    — SnmpPoll (artisan snmp:poll)
database/
  migrations/          — users, access_points, bandwidth_history, activity_logs
  seeders/             — UserSeeder, AccessPointSeeder
resources/views/
  layouts/app.blade.php
  auth/login.blade.php
  dashboard/index.blade.php
  access-points/{index,create,edit,show}.blade.php
  admins/{index,create,edit}.blade.php
  logs/index.blade.php
```

## Running

```bash
bash start.sh
```

Startup script handles:
1. MySQL initialization and startup
2. Database creation
3. Laravel migrations
4. Demo data seeding
5. `php artisan serve` on port 5000

## SNMP Polling

- Real SNMP via `snmpget()` PHP function when available
- Simulation mode (realistic data) when SNMP is not reachable
- Schedule: `php artisan snmp:poll` every minute (via artisan schedule)
- Manual poll available per-AP in the web interface

## Monitoring Real-Time via VPN (di Localhost, bukan di Replit)

Replit sandbox **tidak mendukung VPN L2TP/IPSec** (tidak ada `/dev/ppp` / `/dev/net/tun` — kernel restriction platform). Jadi di preview Replit, SNMP polling selalu jatuh ke "simulation mode". Untuk monitoring real-time ke jaringan CWE, jalankan project ini di komputer lokal (Windows) yang VPN-nya sudah terhubung:

1. **Prasyarat lokal**: PHP 8.2+ dengan ekstensi `snmp` aktif (`php_snmp.dll` di `php.ini`), MySQL/MariaDB, Composer, Node (untuk asset build jika perlu).
2. `composer install`, copy `.env.example` → `.env`, isi `DB_*` sesuai MySQL lokal, `php artisan key:generate`, `php artisan migrate --seed`.
3. Set environment variable VPN sebelum start (PowerShell):
   ```
   $env:VPN_USER="vpn-cwe"
   $env:VPN_PASSWORD="<password>"
   $env:VPN_PSK="<preshared key>"
   $env:VPN_SERVER="203.77.250.195"
   ```
   `app/Services/VpnConnector.php` otomatis memanggil `vpn-connect.ps1` (bikin VPN profile Windows + `rasdial`) setiap kali `snmp:poll` jalan — tidak perlu connect manual tiap saat, asal env var di atas selalu ter-set di sesi yang menjalankan server/scheduler.
4. Tambahkan Access Point nyata lewat menu **Access Point → Tambah** (bukan seeder demo):
   - IP Address: `10.0.1.67`
   - SNMP Version: `2c`
   - SNMP Community: sesuai yang dipakai di Paessler (default biasanya `public`)
   - Port: `161`
   - OID In/Out Octets & If Status: **cek dulu index interface yang benar** — default aplikasi pakai ifIndex `.12`, ini tebakan generik dan kemungkinan besar salah untuk UAP-AC-Pro-Gen2. Jalankan `snmpwalk -v2c -c public 10.0.1.67 1.3.6.1.2.1.2.2.1.2` untuk melihat daftar interface & index yang benar, baru isi OID `1.3.6.1.2.1.2.2.1.10.<index>` (in), `.16.<index>` (out), `.8.<index>` (status) di form edit AP.
5. Jalankan polling terus-menerus: `php artisan schedule:work` (biarkan berjalan di terminal), atau daftarkan `php artisan schedule:run` di Windows Task Scheduler tiap menit. Polling manual bisa lewat tombol "Poll" di halaman detail AP atau `php artisan snmp:poll`.

## User Preferences
- Language: Indonesian (Bahasa Indonesia)
- Dark sidebar, clean card-based UI
- Bootstrap 5 for UI framework
