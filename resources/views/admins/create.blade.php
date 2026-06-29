@extends('layouts.app')
@section('title', 'Tambah Administrator')
@section('page-title', 'Tambah Administrator')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Tambah Administrator</div>
        <div class="page-subtitle">Buat akun baru untuk mengakses sistem monitoring.</div>
    </div>
    <a href="{{ route('admins.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-6">
        <form method="POST" action="{{ route('admins.store') }}">
            @csrf
            <div class="form-card mb-4">
                <h6 style="font-weight:700;margin-bottom:20px;color:#1e293b"><i class="bi bi-person-fill me-2 text-primary"></i>Data Akun</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                            placeholder="contoh: admin_budi" value="{{ old('username') }}">
                        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                            placeholder="Nama Lengkap" value="{{ old('full_name') }}">
                        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            placeholder="email@domain.com" value="{{ old('email') }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Peran <span class="text-danger">*</span></label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror">
                            <option value="admin" {{ old('role','admin')==='admin'?'selected':'' }}>Administrator</option>
                            <option value="super_admin" {{ old('role')==='super_admin'?'selected':'' }}>Super Admin</option>
                        </select>
                        <div style="font-size:11px;color:#64748b;margin-top:4px">Super Admin memiliki akses penuh ke semua fitur.</div>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                            placeholder="Minimal 6 karakter">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                                {{ old('is_active', '1') ? 'checked':'' }} style="width:40px;height:22px">
                            <label class="form-check-label ms-2" for="isActive">
                                <strong>Aktifkan Akun</strong>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button>
                <a href="{{ route('admins.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
