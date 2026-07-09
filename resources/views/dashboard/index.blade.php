@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Monitoring')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card border-primary">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Total Access Point</div>
                    <div class="stat-value" id="statTotal">{{ $totalAp }}</div>
                    <div class="stat-desc">Perangkat terdaftar</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-router-fill"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card border-success">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Online</div>
                    <div class="stat-value text-success" id="statOnline">{{ $onlineAp }}</div>
                    <div class="stat-desc">Perangkat aktif</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-wifi"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card border-danger">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Offline</div>
                    <div class="stat-value text-danger" id="statOffline">{{ $offlineAp }}</div>
                    <div class="stat-desc">Perangkat mati / error</div>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-wifi-off"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card border-info">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Client Terhubung</div>
                    <div class="stat-value text-info" id="statClients">{{ $totalClients }}</div>
                    <div class="stat-desc">Pengguna WiFi aktif</div>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bandwidth Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card border-warning">
            <div class="stat-label"><i class="bi bi-calendar-day me-1"></i>Bandwidth Hari Ini</div>
            <div class="d-flex align-items-end gap-3 mt-2">
                <div>
                    <div class="text-muted" style="font-size:11px">Download</div>
                    <div style="font-size:20px;font-weight:800;color:#d97706">{{ $hasBandwidthHistory ? $todayInGb . ' GB' : '—' }}</div>
                </div>
                <div>
                    <div class="text-muted" style="font-size:11px">Upload</div>
                    <div style="font-size:20px;font-weight:800;color:#2563eb">{{ $hasBandwidthHistory ? $todayOutGb . ' GB' : '—' }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card border-info">
            <div class="stat-label"><i class="bi bi-calendar-week me-1"></i>Bandwidth Minggu Ini</div>
            <div class="d-flex align-items-end gap-3 mt-2">
                <div>
                    <div class="text-muted" style="font-size:11px">Download</div>
                    <div style="font-size:20px;font-weight:800;color:#0891b2">{{ $weekInGb }} GB</div>
                </div>
                <div>
                    <div class="text-muted" style="font-size:11px">Upload</div>
                    <div style="font-size:20px;font-weight:800;color:#2563eb">{{ $weekOutGb }} GB</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card border-secondary">
            <div class="stat-label"><i class="bi bi-calendar-month me-1"></i>Bandwidth Bulan Ini</div>
            <div class="d-flex align-items-end gap-3 mt-2">
                <div>
                    <div class="text-muted" style="font-size:11px">Download</div>
                    <div style="font-size:20px;font-weight:800;color:#475569">{{ $monthInGb }} GB</div>
                </div>
                <div>
                    <div class="text-muted" style="font-size:11px">Upload</div>
                    <div style="font-size:20px;font-weight:800;color:#2563eb">{{ $monthOutGb }} GB</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-graph-up me-2 text-primary"></i>Trafik Bandwidth Hari Ini</span>
                <span class="live-indicator"><span class="live-dot"></span> Real-time</span>
            </div>
            <div class="card-body">
                @if($hasBandwidthHistory)
                    <div class="chart-wrapper">
                        <canvas id="bandwidthChart"></canvas>
                    </div>
                @else
                    <div class="border rounded p-4 text-center text-muted" style="min-height: 180px; display:flex; align-items:center; justify-content:center; flex-direction:column; gap:8px;">
                        <i class="bi bi-info-circle" style="font-size:24px"></i>
                        <div>Belum ada data bandwidth hari ini.</div>
                        <div style="font-size:12px">Pastikan polling SNMP berjalan dan perangkat AP bisa diakses.</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Status AP</div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div style="max-height:180px;max-width:180px;width:100%">
                    <canvas id="statusChart"></canvas>
                </div>
                <div class="d-flex gap-3 mt-3" style="font-size:12px">
                    <span><span class="status-dot status-up">Online</span> <strong>{{ $statusData['online'] }}</strong></span>
                    <span><span class="status-dot status-down">Offline</span> <strong>{{ $statusData['offline'] }}</strong></span>
                    <span><span class="status-dot status-unknown">Unknown</span> <strong>{{ $statusData['unknown'] }}</strong></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Access Point Table -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-router-fill me-2 text-primary"></i>Status Access Point</span>
        <div class="d-flex gap-2">
            <button onclick="refreshTable()" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-arrow-clockwise me-1"></i>Refresh
            </button>
            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('access-points.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Tambah AP
            </a>
            @endif
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="apTable">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Nama Access Point</th>
                        <th>IP Address</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Client Aktif</th>
                        <th>Download</th>
                        <th>Upload</th>
                        <th>Terakhir Cek</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="apTableBody">
                    @foreach($accessPoints as $i => $ap)
                    <tr>
                        <td class="ps-4 text-muted">{{ $i + 1 }}</td>
                        <td><strong>{{ $ap->name }}</strong></td>
                        <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:12px">{{ $ap->ip_address }}</code></td>
                        <td>{{ $ap->location ?? '—' }}</td>
                        <td>
                            <span class="status-dot status-{{ $ap->last_status }}">
                                {{ $ap->getStatusLabel() }}
                            </span>
                        </td>
                        <td>
                            @if($ap->last_status === 'up')
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold">{{ $ap->last_client_count ?? 0 }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($ap->last_status === 'up')
                                <span class="text-success fw-semibold">↓ {{ \App\Models\AccessPoint::formatBps($ap->last_in_bps ?? 0) }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($ap->last_status === 'up')
                                <span class="text-primary fw-semibold">↑ {{ \App\Models\AccessPoint::formatBps($ap->last_out_bps ?? 0) }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:#64748b">{{ $ap->last_checked_at?->diffForHumans() ?? '—' }}</td>
                        <td>
                            <a href="{{ route('access-points.show', $ap) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const dashboardRefreshSeconds = 5;

async function refreshDashboardData() {
    try {
        const response = await fetch('{{ route("api.status") }}', { cache: 'no-store' });
        if (!response.ok) {
            throw new Error('Gagal mengambil data dashboard');
        }

        const data = await response.json();
        const tbody = document.getElementById('apTableBody');

        if (tbody) {
            const rows = data.aps.map((ap, i) => {
                const st = ap.status;
                const safe = {
                    name: ap.name,
                    ip: ap.ip_address,
                    loc: ap.location || '—',
                    label: ap.status_label,
                    clients: ap.client_count,
                    in_bps: ap.in_bps,
                    out_bps: ap.out_bps,
                    checked: ap.last_checked,
                    id: parseInt(ap.id, 10) || 0,
                };
                const upBadge = `<span class="badge bg-primary bg-opacity-10 text-primary fw-semibold">${safe.clients}</span>`;
                const downBadge = '<span class="text-muted">—</span>';
                return `<tr>
                    <td class="ps-4 text-muted">${i + 1}</td>
                    <td><strong>${safe.name}</strong></td>
                    <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:12px">${safe.ip}</code></td>
                    <td>${safe.loc}</td>
                    <td><span class="status-dot status-${st}">${safe.label}</span></td>
                    <td>${st === 'up' ? upBadge : downBadge}</td>
                    <td>${st === 'up' ? `<span class="text-success fw-semibold">↓ ${safe.in_bps}</span>` : downBadge}</td>
                    <td>${st === 'up' ? `<span class="text-primary fw-semibold">↑ ${safe.out_bps}</span>` : downBadge}</td>
                    <td style="font-size:12px;color:#64748b">${safe.checked}</td>
                    <td><a href="/access-points/${safe.id}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a></td>
                </tr>`;
            }).join('');
            tbody.innerHTML = rows;
        }

        if (document.getElementById('statOnline')) {
            document.getElementById('statOnline').textContent = data.summary.online;
        }
        if (document.getElementById('statOffline')) {
            document.getElementById('statOffline').textContent = data.summary.offline;
        }
        if (document.getElementById('statClients')) {
            document.getElementById('statClients').textContent = data.summary.clients;
        }
        if (document.getElementById('statTotal')) {
            document.getElementById('statTotal').textContent = data.summary.total;
        }
    } catch (error) {
        console.warn('Refresh dashboard gagal:', error);
    }
}

// ── Bandwidth Chart ──
@if($hasBandwidthHistory)
const chartData = @json($chartData);
const labels = Array.from({length:24}, (_,i) => `${String(i).padStart(2,'0')}:00`);
const inData  = new Array(24).fill(0);
const outData = new Array(24).fill(0);
chartData.forEach(d => { inData[d.hour] = d.in_bps / 1000; outData[d.hour] = d.out_bps / 1000; });

const bwChart = new Chart(document.getElementById('bandwidthChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [
            {
                label: 'Download (Kbps)',
                data: inData,
                borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,.08)',
                tension: .4, fill: true, pointRadius: 2,
            },
            {
                label: 'Upload (Kbps)',
                data: outData,
                borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.08)',
                tension: .4, fill: true, pointRadius: 2,
            }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'top', labels: { font: { size:12 } } } },
        scales: {
            y: { beginAtZero: true, ticks: { font:{size:11} }, grid: { color:'#f1f5f9' } },
            x: { ticks: { font:{size:10}, maxTicksLimit:12 }, grid: { display:false } }
        }
    }
});
@endif

// ── Status Donut Chart ──
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Online','Offline','Unknown'],
        datasets: [{
            data: [{{ $statusData['online'] }}, {{ $statusData['offline'] }}, {{ $statusData['unknown'] }}],
            backgroundColor: ['#16a34a','#dc2626','#94a3b8'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display:false } },
        cutout: '70%',
    }
});

// ── Auto-refresh dashboard every few seconds ──
refreshDashboardData();
setInterval(refreshDashboardData, dashboardRefreshSeconds * 1000);
</script>
@endpush
