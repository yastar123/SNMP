<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SNMP Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow: hidden;
        }

        /* ── Split wrapper ── */
        .split-wrapper {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* ══════════════════════════════════
           LEFT PANEL — branding / info
        ══════════════════════════════════ */
        .panel-left {
            flex: 0 0 58%;
            background: linear-gradient(145deg, #050e2b 0%, #0a2057 40%, #0d3080 70%, #0a52cc 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 64px;
            overflow: hidden;
        }

        /* Animated rings */
        .ring-container {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }
        .ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(99, 179, 237, 0.15);
            animation: pulse-ring 5s ease-out infinite;
        }
        .ring:nth-child(1) { width: 500px; height: 500px; bottom: -100px; right: -100px; animation-delay: 0s; }
        .ring:nth-child(2) { width: 700px; height: 700px; bottom: -200px; right: -200px; animation-delay: 1.5s; }
        .ring:nth-child(3) { width: 900px; height: 900px; bottom: -300px; right: -300px; animation-delay: 3s; }
        .ring:nth-child(4) { width: 300px; height: 300px; top: -60px; left: -60px; animation-delay: 0.8s; border-color: rgba(99,179,237,0.1); }

        @keyframes pulse-ring {
            0%   { transform: scale(0.85); opacity: 0.8; }
            50%  { opacity: 0.3; }
            100% { transform: scale(1.15); opacity: 0; }
        }

        /* Floating dots */
        .dot {
            position: absolute;
            border-radius: 50%;
            background: rgba(99, 179, 237, 0.25);
            animation: float-dot 6s ease-in-out infinite;
        }
        .dot:nth-child(5) { width: 8px; height: 8px; top: 20%; left: 15%; animation-delay: 0s; }
        .dot:nth-child(6) { width: 5px; height: 5px; top: 60%; left: 8%; animation-delay: 2s; }
        .dot:nth-child(7) { width: 6px; height: 6px; top: 35%; right: 18%; animation-delay: 1s; }
        .dot:nth-child(8) { width: 4px; height: 4px; top: 75%; right: 22%; animation-delay: 3s; }
        @keyframes float-dot {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-14px); }
        }

        /* Grid overlay */
        .grid-overlay {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(99,179,237,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,179,237,0.04) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }

        /* Left content */
        .brand-logo {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 34px; color: #fff;
            box-shadow: 0 12px 32px rgba(59,130,246,0.5);
            margin-bottom: 32px;
            position: relative; z-index: 2;
        }

        .brand-title {
            font-size: 34px; font-weight: 800; color: #fff;
            line-height: 1.15; margin-bottom: 12px;
            position: relative; z-index: 2;
        }
        .brand-title span { color: #63b3ed; }

        .brand-subtitle {
            font-size: 15px; color: rgba(255,255,255,0.65);
            max-width: 380px; line-height: 1.7;
            margin-bottom: 48px;
            position: relative; z-index: 2;
        }

        /* Feature pills */
        .feature-list {
            display: flex; flex-direction: column; gap: 14px;
            position: relative; z-index: 2;
        }
        .feature-item {
            display: flex; align-items: center; gap: 14px;
        }
        .feature-icon {
            width: 40px; height: 40px; flex-shrink: 0;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #93c5fd;
        }
        .feature-text { color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.4; }
        .feature-text strong { color: #fff; display: block; font-size: 14px; }

        /* Stats bar */
        .stats-bar {
            position: absolute; bottom: 36px; left: 64px; right: 64px;
            display: flex; gap: 32px;
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px;
            z-index: 2;
        }
        .stat-item { text-align: left; }
        .stat-num { font-size: 22px; font-weight: 800; color: #fff; }
        .stat-label { font-size: 11px; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: .5px; margin-top: 2px; }

        /* ══════════════════════════════════
           RIGHT PANEL — login form
        ══════════════════════════════════ */
        .panel-right {
            flex: 1;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 48px;
            position: relative;
            overflow-y: auto;
        }

        .form-card {
            width: 100%;
            max-width: 360px;
        }

        .form-header { margin-bottom: 32px; }
        .form-header h2 {
            font-size: 24px; font-weight: 800; color: #0f172a;
            margin-bottom: 4px;
        }
        .form-header p { font-size: 13px; color: #64748b; }

        .form-label { font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }

        .input-wrap { position: relative; }
        .input-wrap .bi {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%); color: #94a3b8; font-size: 15px;
            pointer-events: none;
        }
        .form-control {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 11px 14px 11px 38px;
            font-size: 14px;
            background: #fff;
            color: #1e293b;
            transition: border-color .15s, box-shadow .15s;
            outline: none;
            -webkit-appearance: none;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }
        .form-control.is-invalid { border-color: #dc2626; }
        .invalid-feedback { font-size: 12px; color: #dc2626; margin-top: 4px; }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff; border: none;
            border-radius: 10px; padding: 12px;
            font-size: 15px; font-weight: 700;
            cursor: pointer; transition: all .2s;
            margin-top: 6px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37,99,235,.35);
        }
        .btn-login:active { transform: translateY(0); }

        .remember-row {
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 4px;
        }
        .form-check-input {
            width: 16px; height: 16px;
            border: 1.5px solid #cbd5e1;
            border-radius: 4px; cursor: pointer; accent-color: #2563eb;
        }
        .form-check-label { font-size: 13px; color: #475569; cursor: pointer; }

        /* Alert */
        .alert-danger {
            background: #fee2e2; border: none; border-radius: 10px;
            color: #991b1b; font-size: 13px; padding: 10px 14px;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }

        /* Demo box */
        .demo-box {
            margin-top: 24px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 12px; color: #475569;
        }
        .demo-box .demo-title {
            font-weight: 700; color: #1e293b; font-size: 13px;
            margin-bottom: 10px;
            display: flex; align-items: center; gap: 6px;
        }
        .demo-row {
            display: flex; justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .demo-row:last-child { border-bottom: none; }
        .demo-role { font-weight: 600; color: #374151; }
        .demo-cred {
            font-family: 'Courier New', monospace;
            color: #2563eb; font-size: 11px;
            background: #eff6ff; padding: 2px 7px; border-radius: 5px;
            cursor: pointer;
        }
        .demo-cred:hover { background: #dbeafe; }

        /* Footer note */
        .panel-right-footer {
            position: absolute; bottom: 20px; left: 0; right: 0;
            text-align: center; font-size: 11px; color: #94a3b8;
        }

        /* Responsive: collapse left panel on small screens */
        @media (max-width: 768px) {
            .panel-left { display: none; }
            .panel-right { padding: 32px 24px; }
        }
    </style>
</head>
<body>

<div class="split-wrapper">

    <!-- ═══════════════════════════
         LEFT PANEL
    ═══════════════════════════ -->
    <div class="panel-left">
        <div class="ring-container">
            <div class="ring"></div>
            <div class="ring"></div>
            <div class="ring"></div>
            <div class="ring"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        <div class="grid-overlay"></div>

        <div class="brand-logo"><i class="bi bi-wifi"></i></div>

        <div class="brand-title">
            SNMP<br><span>Monitoring</span> System
        </div>
        <p class="brand-subtitle">
            Platform terpusat untuk memantau status dan performa seluruh
            Access Point jaringan WiFi secara real-time.
        </p>

        <div class="feature-list">
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-router"></i></div>
                <div class="feature-text">
                    <strong>Live AP Monitoring</strong>
                    Status online/offline tiap Access Point via SNMP
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="feature-text">
                    <strong>Statistik Traffic</strong>
                    Grafik bandwidth &amp; koneksi klien real-time
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-bell"></i></div>
                <div class="feature-text">
                    <strong>Alert Otomatis</strong>
                    Notifikasi instan saat perangkat down
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="bi bi-shield-lock"></i></div>
                <div class="feature-text">
                    <strong>VPN Secured</strong>
                    Polling via L2TP/IPSec ke jaringan internal
                </div>
            </div>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-num">25</div>
                <div class="stat-label">Access Points</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">3</div>
                <div class="stat-label">Lokasi</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">24/7</div>
                <div class="stat-label">Monitoring</div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════
         RIGHT PANEL
    ═══════════════════════════ -->
    <div class="panel-right">
        <div class="form-card">

            <div class="form-header">
                <h2>Selamat Datang 👋</h2>
                <p>Masuk untuk mengakses dashboard monitoring</p>
            </div>

            @if($errors->any())
                <div class="alert-danger">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-wrap">
                        <i class="bi bi-person"></i>
                        <input type="text" name="username"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="Masukkan username"
                            value="{{ old('username') }}"
                            autocomplete="username" autofocus>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            autocomplete="current-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="remember-row mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk ke Dashboard
                </button>
            </form>

            @if(app()->environment('local', 'development'))
            <div class="demo-box">
                <div class="demo-title">
                    <i class="bi bi-info-circle"></i> Akun Demo
                </div>
                <div class="demo-row">
                    <span class="demo-role">Super Admin</span>
                    <span class="demo-cred" onclick="fillLogin('super_admin','admin123')">super_admin / admin123</span>
                </div>
                <div class="demo-row">
                    <span class="demo-role">Administrator</span>
                    <span class="demo-cred" onclick="fillLogin('admin_budi','budi123')">admin_budi / budi123</span>
                </div>
                <div class="demo-row">
                    <span class="demo-role">Administrator</span>
                    <span class="demo-cred" onclick="fillLogin('admin_sari','sari123')">admin_sari / sari123</span>
                </div>
            </div>
            @endif
        </div>

        <div class="panel-right-footer">
            &copy; {{ date('Y') }} SNMP Monitoring System — CWE Network
        </div>
    </div>

</div>

<script>
function fillLogin(user, pass) {
    document.querySelector('input[name="username"]').value = user;
    document.querySelector('input[name="password"]').value = pass;
    document.querySelector('input[name="username"]').focus();
}
</script>

</body>
</html>
