@extends('layouts.app')
@section('title', 'Edit Administrator')
@section('page-title', 'Edit Administrator')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Edit: {{ $admin->username }}</div>
        <div class="page-subtitle">Perbarui data akun administrator.</div>
    </div>
    <a href="{{ route('admins.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-6">
        <form method="POST" action="{{ route('admins.update', $admin) }}">
            @csrf @method('PUT')
            <div class="form-card mb-4">
                <h6 style="font-weight:700;margin-bottom:20px;color:#1e293b"><i class="bi bi-person-fill me-2 text-primary"></i>Data Akun</h6>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" value="{{ $admin->username }}" disabled>
                    <div style="font-size:11px;color:#64748b;margin-top:3px">Username tidak dapat diubah.</div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                            value="{{ old('full_name', $admin->full_name) }}">
                        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Peran</label>
                        <select name="role" class="form-select" {{ $admin->id === auth()->id() ? 'disabled' : '' }}>
                            <option value="admin" {{ old('role', $admin->role)==='admin'?'selected':'' }}>Administrator</option>
                            <option value="super_admin" {{ old('role', $admin->role)==='super_admin'?'selected':'' }}>Super Admin</option>
                        </select>
                        @if($admin->id === auth()->id())
                            <input type="hidden" name="role" value="{{ $admin->role }}">
                            <div style="font-size:11px;color:#64748b;margin-top:3px">Anda tidak dapat mengubah peran sendiri.</div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password Baru <span class="text-muted">(opsional)</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                            placeholder="Kosongkan jika tidak ingin mengubah">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                    @if($admin->id !== auth()->id())
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                                {{ old('is_active', $admin->is_active) ? 'checked':'' }} style="width:40px;height:22px">
                            <label class="form-check-label ms-2" for="isActive">
                                <strong>Akun Aktif</strong>
                                <div style="font-size:12px;color:#64748b">Nonaktifkan untuk membekukan akun.</div>
                            </label>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                <a href="{{ route('admins.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
