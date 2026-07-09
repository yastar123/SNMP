@extends('layouts.app')
@section('title', 'Tambah Access Point')
@section('page-title', 'Tambah Access Point')

@section('content')
<div class="page-header">
    <div>
        <div class="page-title">Tambah Access Point</div>
        <div class="page-subtitle">Daftarkan perangkat Access Point baru untuk dipantau via SNMP.</div>
    </div>
    <a href="{{ route('access-points.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8">
        <form method="POST" action="{{ route('access-points.store') }}">
            @csrf

            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3" style="font-weight:700;color:#1e293b"><i class="bi bi-router me-2 text-primary"></i>Informasi Perangkat</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Access Point <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: AP-Lobby" value="{{ old('name') }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">IP Address <span class="text-danger">*</span></label>
                        <input type="text" name="ip_address" class="form-control @error('ip_address') is-invalid @enderror"
                            placeholder="192.168.1.10" value="{{ old('ip_address') }}">
                        @error('ip_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Lokasi / Deskripsi</label>
                        <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                            placeholder="Contoh: Lobby Utama Gedung A" value="{{ old('location') }}">
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="form-card mb-4">
                <h6 style="font-weight:700;color:#1e293b;margin-bottom:16px"><i class="bi bi-gear me-2 text-primary"></i>Konfigurasi SNMP</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">SNMP Community <span class="text-danger">*</span></label>
                        <input type="text" name="snmp_community" class="form-control @error('snmp_community') is-invalid @enderror"
                            placeholder="public" value="{{ old('snmp_community', 'public') }}">
                        @error('snmp_community')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Versi SNMP <span class="text-danger">*</span></label>
                        <select name="snmp_version" class="form-select @error('snmp_version') is-invalid @enderror">
                            <option value="1"  {{ old('snmp_version')=='1'  ? 'selected':'' }}>v1</option>
                            <option value="2c" {{ old('snmp_version','2c')=='2c' ? 'selected':'' }}>v2c</option>
                            <option value="3"  {{ old('snmp_version')=='3'  ? 'selected':'' }}>v3</option>
                        </select>
                        @error('snmp_version')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Port SNMP <span class="text-danger">*</span></label>
                        <input type="number" name="snmp_port" class="form-control @error('snmp_port') is-invalid @enderror"
                            value="{{ old('snmp_port', 161) }}" min="1" max="65535">
                        @error('snmp_port')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="form-card mb-4">
                <h6 style="font-weight:700;color:#1e293b;margin-bottom:4px"><i class="bi bi-diagram-3 me-2 text-primary"></i>OID Konfigurasi</h6>
                <p style="font-size:12px;color:#64748b;margin-bottom:16px">Object Identifier SNMP yang digunakan untuk membaca data perangkat (gunakan default jika tidak yakin).</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">OID In Octets (Download)</label>
                        <input type="text" name="oid_in_octets" class="form-control form-control-sm font-monospace"
                            value="{{ old('oid_in_octets', '1.3.6.1.2.1.2.2.1.10.12') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">OID Out Octets (Upload)</label>
                        <input type="text" name="oid_out_octets" class="form-control form-control-sm font-monospace"
                            value="{{ old('oid_out_octets', '1.3.6.1.2.1.2.2.1.16.12') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">OID Interface Status</label>
                        <input type="text" name="oid_if_status" class="form-control form-control-sm font-monospace"
                            value="{{ old('oid_if_status', '1.3.6.1.2.1.2.2.1.8.12') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">OID Client Count <span class="text-muted">(opsional)</span></label>
                        <input type="text" name="oid_client_count" class="form-control form-control-sm font-monospace"
                            placeholder="Kosongkan jika tidak ada" value="{{ old('oid_client_count') }}">
                    </div>
                </div>
            </div>

            <div class="form-card mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                        {{ old('is_active', '1') ? 'checked' : '' }} style="width:40px;height:22px">
                    <label class="form-check-label ms-2" for="isActive">
                        <strong>Aktifkan Pemantauan</strong>
                        <div style="font-size:12px;color:#64748b">Jika diaktifkan, sistem akan memantau Access Point ini secara berkala.</div>
                    </label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Access Point</button>
                <a href="{{ route('access-points.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
