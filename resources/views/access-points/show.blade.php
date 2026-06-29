@extends('layouts.app')
@section('title', $accessPoint->name)
@section('page-title', $accessPoint->name)

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">{{ $accessPoint->name }}</div>
        <div class="page-subtitle">Detail dan riwayat bandwidth Access Point.</div>
    </div>
    <div class="d-flex gap-2">
        @if(auth()->user()->isSuperAdmin())
        <form method="POST" action="{{ route('access-points.poll', $accessPoint) }}">
            @csrf
            <button class="btn btn-outline-info btn-sm"><i class="bi bi-arrow-clockwise me-1"></i>Poll Sekarang</button>
        </form>
        <a href="{{ route('access-points.edit', $accessPoint) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit</a>
        @endif
        <a href="{{ route('access-points.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Info Card -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Perangkat</div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div style="width:56px;height:56px;border-radius:14px;background:{{ $accessPoint->last_status==='up' ? '#dcfce7' : ($accessPoint->last_status==='down'?'#fee2e2':'#f1f5f9') }};display:flex;align-items:center;justify-content:center;font-size:28px;margin-right:14px">
                        <i class="bi bi-router-fill" style="color:{{ $accessPoint->last_status==='up' ? '#16a34a' : ($accessPoint->last_status==='down'?'#dc2626':'#94a3b8') }}"></i>
                    </div>
                    <div>
                        <div style="font-size:18px;font-weight:800">{{ $accessPoint->name }}</div>
                        <span class="status-dot status-{{ $accessPoint->last_status }}">{{ $accessPoint->getStatusLabel() }}</span>
                    </div>
                </div>
                <table style="width:100%;font-size:13px;border-collapse:collapse">
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:8px 4px;color:#64748b;font-weight:600;width:40%">IP Address</td>
                        <td style="padding:8px 4px"><code style="background:#f1f5f9;padding:2px 8px;border-radius:5px">{{ $accessPoint->ip_address }}</code></td>
                    </tr>
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:8px 4px;color:#64748b;font-weight:600">Lokasi</td>
                        <td style="padding:8px 4px">{{ $accessPoint->location ?? '—' }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:8px 4px;color:#64748b;font-weight:600">SNMP Community</td>
                        <td style="padding:8px 4px">{{ $accessPoint->snmp_community }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:8px 4px;color:#64748b;font-weight:600">Versi SNMP</td>
                        <td style="padding:8px 4px">v{{ $accessPoint->snmp_version }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:8px 4px;color:#64748b;font-weight:600">Port SNMP</td>
                        <td style="padding:8px 4px">{{ $accessPoint->snmp_port }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:8px 4px;color:#64748b;font-weight:600">Client Aktif</td>
                        <td style="padding:8px 4px">{{ $accessPoint->last_status === 'up' ? ($accessPoint->last_client_count ?? 0) : '—' }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:8px 4px;color:#64748b;font-weight:600">Download</td>
                        <td style="padding:8px 4px">{{ $accessPoint->last_status === 'up' ? \App\Models\AccessPoint::formatBps($accessPoint->last_in_bps) : '—' }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:8px 4px;color:#64748b;font-weight:600">Upload</td>
                        <td style="padding:8px 4px">{{ $accessPoint->last_status === 'up' ? \App\Models\AccessPoint::formatBps($accessPoint->last_out_bps) : '—' }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f1f5f9">
                        <td style="padding:8px 4px;color:#64748b;font-weight:600">Terakhir Cek</td>
                        <td style="padding:8px 4px">{{ $accessPoint->last_checked_at?->format('d M Y H:i:s') ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 4px;color:#64748b;font-weight:600">Monitor</td>
                        <td style="padding:8px 4px">
                            @if($accessPoint->is_active)
                                <span class="badge" style="background:#dcfce7;color:#16a34a">Aktif</span>
                            @else
                                <span class="badge" style="background:#f1f5f9;color:#64748b">Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Today Chart -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up me-2 text-primary"></i>Trafik Bandwidth Hari Ini</div>
            <div class="card-body">
                <div class="chart-wrapper" style="height:260px">
                    <canvas id="detailChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- History Table -->
<div class="card">
    <div class="card-header"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Polling SNMP (50 terakhir)</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:13px">
                <thead>
                    <tr>
                        <th class="ps-4">Waktu</th>
                        <th>Status</th>
                        <th>Download</th>
                        <th>Upload</th>
                        <th>Client</th>
                        <th>In Octets</th>
                        <th>Out Octets</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $h)
                    <tr>
                        <td class="ps-4">{{ $h->recorded_at->format('d M H:i:s') }}</td>
                        <td><span class="status-dot status-{{ $h->status }}">{{ $h->status === 'up' ? 'Online' : 'Offline' }}</span></td>
                        <td class="text-success">↓ {{ \App\Models\AccessPoint::formatBps($h->in_bps) }}</td>
                        <td class="text-primary">↑ {{ \App\Models\AccessPoint::formatBps($h->out_bps) }}</td>
                        <td>{{ $h->client_count }}</td>
                        <td class="font-monospace text-muted" style="font-size:12px">{{ number_format($h->in_octets) }}</td>
                        <td class="font-monospace text-muted" style="font-size:12px">{{ number_format($h->out_octets) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat polling.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chartHourly = @json($chartHourly);
const labels = Array.from({length:24}, (_,i) => `${String(i).padStart(2,'0')}:00`);
const inData  = new Array(24).fill(null);
const outData = new Array(24).fill(null);
chartHourly.forEach(d => { inData[d.hour] = d.in_bps/1000; outData[d.hour] = d.out_bps/1000; });

new Chart(document.getElementById('detailChart'), {
    type: 'line',
    data: {
        labels,
        datasets: [
            { label:'Download (Kbps)', data:inData, borderColor:'#16a34a', backgroundColor:'rgba(22,163,74,.08)', tension:.4, fill:true, pointRadius:3 },
            { label:'Upload (Kbps)',   data:outData, borderColor:'#2563eb', backgroundColor:'rgba(37,99,235,.08)', tension:.4, fill:true, pointRadius:3 }
        ]
    },
    options: {
        responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{position:'top'} },
        scales:{
            y:{ beginAtZero:true, grid:{color:'#f1f5f9'} },
            x:{ grid:{display:false}, ticks:{maxTicksLimit:12} }
        }
    }
});
</script>
@endpush
