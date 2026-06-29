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

## User Preferences
- Language: Indonesian (Bahasa Indonesia)
- Dark sidebar, clean card-based UI
- Bootstrap 5 for UI framework
