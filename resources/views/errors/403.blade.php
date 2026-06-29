<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>403 — Akses Ditolak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>body{min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f1f5f9;font-family:'Segoe UI',system-ui,sans-serif}</style>
</head>
<body>
<div class="text-center">
    <div style="font-size:80px;color:#e2e8f0"><i class="bi bi-shield-x"></i></div>
    <h1 style="font-size:28px;font-weight:800;color:#1e293b;margin:16px 0 8px">403 — Akses Ditolak</h1>
    <p style="color:#64748b;margin-bottom:24px">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
    </a>
</div>
</body>
</html>
