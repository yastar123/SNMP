@extends('layouts.app')
@section('title', 'Manajemen Administrator')
@section('page-title', 'Manajemen Administrator')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Administrator</div>
        <div class="page-subtitle">Kelola akun pengguna yang memiliki akses ke sistem.</div>
    </div>
    <a href="{{ route('admins.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i>Tambah Administrator
    </a>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="d-flex gap-2 flex-wrap align-items-end">
            <div style="flex:1;min-width:200px">
                <label class="form-label mb-1">Cari</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Username, nama, email..." value="{{ request('search') }}">
            </div>
            <div>
                <label class="form-label mb-1">Peran</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    <option value="super_admin" {{ request('role')==='super_admin'?'selected':'' }}>Super Admin</option>
                    <option value="admin" {{ request('role')==='admin'?'selected':'' }}>Administrator</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search me-1"></i>Cari</button>
                <a href="{{ route('admins.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Legend -->
<div class="d-flex gap-3 mb-3 flex-wrap" style="font-size:12px">
    <span><span class="badge" style="background:#dbeafe;color:#1d4ed8">Super Admin</span> Akses penuh ke semua fitur</span>
    <span><span class="badge" style="background:#f1f5f9;color:#475569">Administrator</span> Lihat dashboard monitoring saja</span>
    <span><span class="badge" style="background:#fee2e2;color:#991b1b">Dibekukan</span> Tidak dapat login</span>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-people-fill me-2 text-primary"></i>Daftar Administrator ({{ $admins->total() }})</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Hak Akses</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $i => $admin)
                    <tr class="{{ ! $admin->is_active ? 'opacity-75' : '' }}">
                        <td class="ps-4 text-muted">{{ $admins->firstItem() + $i }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:34px;height:34px;border-radius:50%;background:{{ $admin->isSuperAdmin() ? '#dbeafe' : '#f1f5f9' }};display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:{{ $admin->isSuperAdmin() ? '#1d4ed8' : '#475569' }}">
                                    {{ strtoupper(substr($admin->full_name ?? $admin->username, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600">{{ $admin->username }}</div>
                                    @if($admin->id === auth()->id())
                                        <span style="font-size:10px;background:#fef9c3;color:#854d0e;padding:1px 6px;border-radius:10px">Saya</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $admin->full_name ?? '—' }}</td>
                        <td style="font-size:13px">{{ $admin->email ?? '—' }}</td>
                        <td>
                            @if($admin->isSuperAdmin())
                                <span class="role-super"><i class="bi bi-shield-fill-check me-1"></i>Super Admin</span>
                            @else
                                <span class="role-admin"><i class="bi bi-person me-1"></i>Administrator</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:#64748b">
                            {{ $admin->isSuperAdmin() ? 'Semua fitur (full access)' : 'Lihat dashboard saja' }}
                        </td>
                        <td>
                            @if($admin->is_active)
                                <span class="badge" style="background:#dcfce7;color:#16a34a">Aktif</span>
                            @else
                                <span class="badge" style="background:#fee2e2;color:#991b1b">Dibekukan</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admins.edit', $admin) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($admin->id !== auth()->id())
                                <form method="POST" action="{{ route('admins.toggle', $admin) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm {{ $admin->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                        title="{{ $admin->is_active ? 'Bekukan' : 'Aktifkan' }}">
                                        <i class="bi bi-{{ $admin->is_active ? 'slash-circle' : 'check-circle' }}"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admins.destroy', $admin) }}" class="d-inline"
                                    onsubmit="return confirm('Yakin hapus akun {{ $admin->username }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-people" style="font-size:40px;display:block;margin-bottom:10px;opacity:.3"></i>
                            Belum ada administrator.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($admins->hasPages())
    <div class="card-footer bg-white py-3">
        {{ $admins->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
