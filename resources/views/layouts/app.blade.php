<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SNMP Monitoring</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --sidebar-active: #2563eb;
            --topbar-h: 64px;
            --accent: #2563eb;
            --accent-light: #dbeafe;
        }

        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Segoe UI', system-ui, sans-serif; background: #f1f5f9; color: #1e293b; }

        /* ─── Sidebar ─── */
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-width);
            background: var(--sidebar-bg); display: flex; flex-direction: column;
            z-index: 1000; transition: width .25s ease;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 20px 20px 16px; border-bottom: 1px solid #1e293b;
            text-decoration: none;
        }
        .brand-icon {
            width: 40px; height: 40px; background: var(--accent);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 20px; flex-shrink: 0;
        }
        .brand-text { color: #f8fafc; }
        .brand-text .title { font-weight: 700; font-size: 14px; line-height: 1.2; }
        .brand-text .subtitle { font-size: 11px; color: #94a3b8; }

        .sidebar-nav { flex: 1; padding: 12px 0; overflow-y: auto; }
        .nav-section-label {
            font-size: 10px; font-weight: 600; color: #475569; text-transform: uppercase;
            letter-spacing: .08em; padding: 12px 20px 4px;
        }
        .nav-item { display: block; }
        .nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 20px; color: #94a3b8; text-decoration: none;
            font-size: 14px; border-radius: 0; transition: all .15s;
            border-left: 3px solid transparent;
        }
        .nav-link:hover { background: var(--sidebar-hover); color: #e2e8f0; }
        .nav-link.active { background: #1e3a6e; color: #fff; border-left-color: var(--accent); }
        .nav-link i { font-size: 18px; width: 20px; text-align: center; flex-shrink: 0; }

        .sidebar-footer {
            padding: 16px 20px; border-top: 1px solid #1e293b;
        }
        .user-card {
            display: flex; align-items: center; gap: 10px;
            background: #1e293b; border-radius: 10px; padding: 10px 12px;
        }
        .user-avatar {
            width: 36px; height: 36px; background: var(--accent);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 14px; flex-shrink: 0;
        }
        .user-info .name { font-size: 13px; font-weight: 600; color: #f1f5f9; }
        .user-info .role { font-size: 11px; color: #94a3b8; }
        .btn-logout {
            margin-left: auto; background: none; border: none; color: #64748b;
            cursor: pointer; padding: 4px 6px; border-radius: 6px; transition: all .15s;
        }
        .btn-logout:hover { color: #ef4444; background: #fee2e2; }

        /* ─── Main ─── */
        .main-wrapper { margin-left: var(--sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }

        .topbar {
            height: var(--topbar-h); background: #fff; display: flex; align-items: center;
            padding: 0 28px; border-bottom: 1px solid #e2e8f0;
            position: sticky; top: 0; z-index: 500; gap: 16px;
        }
        .topbar-title { font-size: 18px; font-weight: 700; color: #1e293b; flex: 1; }
        .topbar-badge {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 12px; padding: 4px 10px; border-radius: 20px;
        }
        .badge-online { background: #dcfce7; color: #16a34a; }
        .badge-offline { background: #fee2e2; color: #dc2626; }

        .page-content { flex: 1; padding: 28px; }

        /* ─── Cards ─── */
        .stat-card {
            background: #fff; border-radius: 14px; padding: 20px 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,.07); border-left: 4px solid transparent;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,.12); }
        .stat-card.border-primary { border-left-color: #2563eb; }
        .stat-card.border-success { border-left-color: #16a34a; }
        .stat-card.border-danger  { border-left-color: #dc2626; }
        .stat-card.border-warning { border-left-color: #d97706; }
        .stat-card.border-info    { border-left-color: #0891b2; }
        .stat-card.border-secondary { border-left-color: #64748b; }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; }
        .stat-value { font-size: 28px; font-weight: 800; margin: 8px 0 4px; }
        .stat-label { font-size: 13px; color: #64748b; font-weight: 500; }
        .stat-desc { font-size: 11px; color: #94a3b8; margin-top: 4px; }

        /* ─── Table ─── */
        .card { border: none; border-radius: 14px; box-shadow: 0 1px 3px rgba(0,0,0,.07); }
        .card-header { background: #fff; border-bottom: 1px solid #f1f5f9; padding: 16px 20px; font-weight: 600; border-radius: 14px 14px 0 0 !important; }
        .table th { font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: #64748b; background: #f8fafc; }
        .table td { vertical-align: middle; font-size: 14px; }
        .table-hover tbody tr:hover { background: #f8fafc; }

        /* ─── Status badges ─── */
        .status-dot {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;
        }
        .status-dot::before { content: ''; width: 7px; height: 7px; border-radius: 50%; }
        .status-up    { background: #dcfce7; color: #16a34a; }
        .status-up::before    { background: #16a34a; animation: pulse-green 2s infinite; }
        .status-down  { background: #fee2e2; color: #dc2626; }
        .status-down::before  { background: #dc2626; }
        .status-unknown { background: #f1f5f9; color: #64748b; }
        .status-unknown::before { background: #94a3b8; }

        @keyframes pulse-green {
            0%, 100% { opacity: 1; }
            50%       { opacity: .4; }
        }

        /* ─── Role badges ─── */
        .role-super { background: #dbeafe; color: #1d4ed8; font-size: 12px; padding: 3px 10px; border-radius: 20px; font-weight: 600; }
        .role-admin { background: #f1f5f9; color: #475569; font-size: 12px; padding: 3px 10px; border-radius: 20px; font-weight: 600; }

        /* ─── Forms ─── */
        .form-card { background: #fff; border-radius: 14px; padding: 28px; box-shadow: 0 1px 3px rgba(0,0,0,.07); }
        .form-label { font-size: 13px; font-weight: 600; color: #374151; }
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px;
            padding: 9px 13px; transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,.12); outline: none;
        }
        .form-control.is-invalid { border-color: #dc2626; }

        /* ─── Alerts ─── */
        .alert { border: none; border-radius: 10px; font-size: 14px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-danger  { background: #fee2e2; color: #991b1b; }
        .alert-warning { background: #fef9c3; color: #854d0e; }

        /* ─── Buttons ─── */
        .btn { border-radius: 8px; font-size: 13px; font-weight: 600; padding: 8px 16px; }
        .btn-sm { padding: 5px 10px; font-size: 12px; }
        .btn-primary { background: var(--accent); border-color: var(--accent); }
        .btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }

        /* ─── Responsive ─── */
        @media (max-width: 768px) {
            .sidebar { width: 70px; }
            .brand-text, .nav-section-label, .nav-link span, .user-info { display: none; }
            .nav-link { justify-content: center; padding: 12px; }
            .main-wrapper { margin-left: 70px; }
            .stat-value { font-size: 22px; }
        }

        /* ─── Page header ─── */
        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; gap: 16px; flex-wrap: wrap; }
        .page-title { font-size: 22px; font-weight: 800; }
        .page-subtitle { font-size: 13px; color: #64748b; margin-top: 2px; }

        /* ─── Chart wrapper ─── */
        .chart-wrapper { position: relative; height: 220px; }

        /* ─── Ping animation for online count ─── */
        .live-indicator { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #16a34a; }
        .live-dot { width: 8px; height: 8px; background: #16a34a; border-radius: 50%; animation: pulse-green 2s infinite; }
    </style>

    @stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-wifi"></i></div>
        <div class="brand-text">
            <div class="title">SNMP Monitor</div>
            <div class="subtitle">WiFi Access Point</div>
        </div>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>

        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('access-points.index') }}" class="nav-link {{ request()->routeIs('access-points.*') ? 'active' : '' }}">
                <i class="bi bi-router-fill"></i>
                <span>Access Point</span>
            </a>
        </div>

        @if(auth()->user()->isSuperAdmin())
        <div class="nav-section-label" style="margin-top:8px">Manajemen</div>

        <div class="nav-item">
            <a href="{{ route('admins.index') }}" class="nav-link {{ request()->routeIs('admins.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Administrator</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('logs.index') }}" class="nav-link {{ request()->routeIs('logs.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span>Log Aktivitas</span>
            </a>
        </div>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->full_name ?? auth()->user()->username, 0, 1)) }}</div>
            <div class="user-info">
                <div class="name">{{ auth()->user()->full_name ?? auth()->user()->username }}</div>
                <div class="role">{{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Administrator' }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                @csrf
                <button type="submit" class="btn-logout" title="Logout"><i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>
    </div>
</aside>

<!-- Main -->
<div class="main-wrapper">
    <header class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="live-indicator" id="liveIndicator">
            <span class="live-dot"></span> Live
        </div>
        <div id="topbarStats" class="d-flex gap-2"></div>
    </header>

    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible mb-4" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Auto-dismiss alerts
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => { el.classList.add('fade'); setTimeout(() => el.remove(), 300); }, 5000);
});

// Live status refresh (topbar)
async function refreshTopbarStatus() {
    try {
        const r = await fetch('{{ route("api.status") }}');
        const d = await r.json();
        const s = d.summary;
        document.getElementById('topbarStats').innerHTML = `
            <span class="topbar-badge badge-online"><i class="bi bi-circle-fill" style="font-size:8px"></i> Online: ${s.online}</span>
            <span class="topbar-badge badge-offline"><i class="bi bi-circle-fill" style="font-size:8px"></i> Offline: ${s.offline}</span>
        `;
    } catch(e) {}
}
refreshTopbarStatus();
setInterval(refreshTopbarStatus, 30000);
</script>
@stack('scripts')
</body>
</html>
