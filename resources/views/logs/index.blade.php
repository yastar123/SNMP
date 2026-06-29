@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Log Aktivitas</div>
        <div class="page-subtitle">Rekam jejak semua aktivitas pengguna di dalam sistem.</div>
    </div>
    <form method="POST" action="{{ route('logs.clear') }}"
        onsubmit="return confirm('Hapus log lebih dari 30 hari lalu?')">
        @csrf @method('DELETE')
        <input type="hidden" name="days" value="30">
        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash me-1"></i>Bersihkan Log Lama</button>
    </form>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="d-flex gap-2 flex-wrap align-items-end">
            <div style="flex:1;min-width:200px">
                <label class="form-label mb-1">Cari</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Aksi, deskripsi..." value="{{ request('search') }}">
            </div>
            <div>
                <label class="form-label mb-1">Jenis Aksi</label>
                <select name="action" class="form-select form-select-sm" style="min-width:160px">
                    <option value="">Semua</option>
                    @foreach($actions as $action)
                    <option value="{{ $action }}" {{ request('action')===$action?'selected':'' }}>{{ $action }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label mb-1">Tanggal</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('logs.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-journal-text me-2 text-primary"></i>Log Aktivitas ({{ $logs->total() }})</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:13px">
                <thead>
                    <tr>
                        <th class="ps-4">Waktu</th>
                        <th>User</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="ps-4" style="color:#64748b;white-space:nowrap">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td>
                            @if($log->user)
                                <div style="font-weight:600">{{ $log->user->username }}</div>
                                <div style="font-size:11px;color:#94a3b8">{{ $log->user->full_name }}</div>
                            @else
                                <span class="text-muted">Sistem</span>
                            @endif
                        </td>
                        <td>
                            @php
                            $badgeStyle = match(true) {
                                str_contains($log->action, 'LOGIN')   => 'background:#dcfce7;color:#16a34a',
                                str_contains($log->action, 'LOGOUT')  => 'background:#f1f5f9;color:#475569',
                                str_contains($log->action, 'DELETED') => 'background:#fee2e2;color:#dc2626',
                                str_contains($log->action, 'CREATED') => 'background:#dbeafe;color:#1d4ed8',
                                str_contains($log->action, 'UPDATED') => 'background:#fef9c3;color:#854d0e',
                                default                               => 'background:#f1f5f9;color:#475569',
                            };
                            @endphp
                            <span class="badge" style="{{ $badgeStyle }}">{{ $log->action }}</span>
                        </td>
                        <td>{{ $log->description ?? '—' }}</td>
                        <td><code style="font-size:11px;background:#f1f5f9;padding:2px 6px;border-radius:4px">{{ $log->ip_address ?? '—' }}</code></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-journal" style="font-size:40px;display:block;margin-bottom:10px;opacity:.3"></i>
                            Belum ada log aktivitas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($logs->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $logs->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
