@extends('layouts.app')

@section('title', 'Manajemen Access Point')
@section('page-title', 'Manajemen Access Point')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Access Point</div>
        <div class="page-subtitle">Kelola dan pantau semua perangkat Access Point SNMP.</div>
    </div>
    @if(auth()->user()->isSuperAdmin())
    <a href="{{ route('access-points.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Access Point
    </a>
    @endif
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('access-points.index') }}" class="d-flex gap-2 flex-wrap align-items-end">
            <div style="flex:1;min-width:200px">
                <label class="form-label mb-1">Cari</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama, IP, lokasi..." value="{{ request('search') }}">
            </div>
            <div>
                <label class="form-label mb-1">Status Monitor</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="active" {{ request('status')==='active' ? 'selected':'' }}>Aktif</option>
                    <option value="inactive" {{ request('status')==='inactive' ? 'selected':'' }}>Nonaktif</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Cari</button>
                <a href="{{ route('access-points.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-router-fill me-2 text-primary"></i>Daftar Access Point ({{ $accessPoints->total() }})</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Nama AP</th>
                        <th>IP Address</th>
                        <th>Lokasi</th>
                        <th>SNMP</th>
                        <th>Status Live</th>
                        <th>Monitor</th>
                        <th>Client</th>
                        <th>Bandwidth</th>
                        <th>Terakhir Cek</th>
                        @if(auth()->user()->isSuperAdmin())
                        <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($accessPoints as $i => $ap)
                    <tr>
                        <td class="ps-4 text-muted">{{ $accessPoints->firstItem() + $i }}</td>
                        <td>
                            <a href="{{ route('access-points.show', $ap) }}" class="fw-semibold text-decoration-none text-dark">{{ $ap->name }}</a>
                        </td>
                        <td><code style="background:#f1f5f9;padding:2px 7px;border-radius:5px;font-size:12px">{{ $ap->ip_address }}</code></td>
                        <td>{{ $ap->location ?? '—' }}</td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary fw-normal" style="font-size:11px">
                                v{{ $ap->snmp_version }} / {{ $ap->snmp_community }} / :{{ $ap->snmp_port }}
                            </span>
                        </td>
                        <td><span class="status-dot status-{{ $ap->last_status }}">{{ $ap->getStatusLabel() }}</span></td>
                        <td>
                            @if($ap->is_active)
                                <span class="badge" style="background:#dcfce7;color:#16a34a">Aktif</span>
                            @else
                                <span class="badge" style="background:#f1f5f9;color:#64748b">Nonaktif</span>
                            @endif
                        </td>
                        <td>{{ $ap->last_status === 'up' ? ($ap->last_client_count ?? 0) : '—' }}</td>
                        <td style="font-size:12px">
                            @if($ap->last_status === 'up')
                                <span class="text-success">↓{{ \App\Models\AccessPoint::formatBps($ap->last_in_bps) }}</span><br>
                                <span class="text-primary">↑{{ \App\Models\AccessPoint::formatBps($ap->last_out_bps) }}</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:#64748b">{{ $ap->last_checked_at?->diffForHumans() ?? '—' }}</td>
                        @if(auth()->user()->isSuperAdmin())
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('access-points.show', $ap) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('access-points.edit', $ap) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('access-points.toggle', $ap) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm {{ $ap->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $ap->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="bi bi-{{ $ap->is_active ? 'pause' : 'play' }}-fill"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('access-points.poll', $ap) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-info" title="Poll SNMP"><i class="bi bi-arrow-clockwise"></i></button>
                                </form>
                                <form method="POST" action="{{ route('access-points.destroy', $ap) }}" class="d-inline"
                                    onsubmit="return confirm('Yakin hapus Access Point {{ $ap->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-5 text-muted">
                            <i class="bi bi-router" style="font-size:40px;display:block;margin-bottom:10px;opacity:.3"></i>
                            Belum ada Access Point terdaftar.
                            @if(auth()->user()->isSuperAdmin())
                                <a href="{{ route('access-points.create') }}" class="d-block mt-2">Tambah sekarang</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($accessPoints->hasPages())
    <div class="card-footer bg-white border-top py-3">
        {{ $accessPoints->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
