<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SNMP Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a6e 50%, #0f172a 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .login-card {
            background: #fff; border-radius: 20px; padding: 40px;
            width: 100%; max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,.4);
        }
        .logo-icon {
            width: 64px; height: 64px; background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-radius: 16px; display: flex; align-items: center; justify-content: center;
            font-size: 32px; color: #fff; margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(37,99,235,.4);
        }
        h1 { font-size: 22px; font-weight: 800; text-align: center; color: #1e293b; margin-bottom: 4px; }
        .subtitle { text-align: center; color: #64748b; font-size: 13px; margin-bottom: 28px; }
        .form-label { font-size: 13px; font-weight: 600; color: #374151; }
        .form-control {
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            padding: 11px 14px; font-size: 14px; transition: all .15s;
        }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.12); outline: none; }
        .form-control.is-invalid { border-color: #dc2626; }
        .invalid-feedback { font-size: 12px; }
        .input-icon { position: relative; }
        .input-icon i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
        .input-icon .form-control { padding-left: 38px; }
        .btn-login {
            background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; border: none;
            border-radius: 10px; padding: 12px; font-size: 15px; font-weight: 700;
            width: 100%; cursor: pointer; transition: all .2s; margin-top: 8px;
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(37,99,235,.35); }
        .demo-box {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;
            padding: 14px 16px; margin-top: 24px; font-size: 12px; color: #475569;
        }
        .demo-box strong { color: #1e293b; }
        .demo-box table { width: 100%; border-collapse: collapse; }
        .demo-box td { padding: 3px 6px; }
        .demo-box td:first-child { font-weight: 600; color: #374151; width: 40%; }
        .wifi-bg {
            position: fixed; inset: 0; overflow: hidden; z-index: -1; pointer-events: none;
        }
        .wifi-ring {
            position: absolute; border: 1px solid rgba(37,99,235,.15);
            border-radius: 50%; animation: expand 4s linear infinite;
        }
        @keyframes expand { from { transform: scale(.5); opacity: 1; } to { transform: scale(3); opacity: 0; } }
    </style>
</head>
<body>
<div class="wifi-bg">
    <div class="wifi-ring" style="width:400px;height:400px;top:50%;left:50%;margin:-200px 0 0 -200px;animation-delay:0s"></div>
    <div class="wifi-ring" style="width:400px;height:400px;top:50%;left:50%;margin:-200px 0 0 -200px;animation-delay:1.3s"></div>
    <div class="wifi-ring" style="width:400px;height:400px;top:50%;left:50%;margin:-200px 0 0 -200px;animation-delay:2.6s"></div>
</div>

<div class="login-card">
    <div class="logo-icon"><i class="bi bi-wifi"></i></div>
    <h1>SNMP Monitoring</h1>
    <p class="subtitle">Sistem Monitoring Jaringan WiFi — Access Point</p>

    @if($errors->any())
        <div class="alert alert-danger py-2 mb-3" style="font-size:13px;border-radius:10px;border:none;background:#fee2e2;color:#991b1b;">
            <i class="bi bi-exclamation-circle-fill me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-icon">
                <i class="bi bi-person"></i>
                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                    placeholder="Masukkan username" value="{{ old('username') }}" autocomplete="username" autofocus>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-icon">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan password" autocomplete="current-password">
            </div>
        </div>
        <div class="d-flex align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember" style="font-size:13px">Ingat saya</label>
            </div>
        </div>
        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
    </form>

    <div class="demo-box">
        <div style="font-weight:700;margin-bottom:8px;color:#1e293b;"><i class="bi bi-info-circle me-1"></i>Akun Demo</div>
        <table>
            <tr><td>Super Admin</td><td>super_admin / admin123</td></tr>
            <tr><td>Administrator</td><td>admin_budi / budi123</td></tr>
            <tr><td>Administrator</td><td>admin_sari / sari123</td></tr>
        </table>
    </div>
</div>
</body>
</html>
