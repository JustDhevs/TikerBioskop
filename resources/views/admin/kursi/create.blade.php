@extends('layouts.admin')

@section('title', 'Tambah Kursi - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Kursi</h1>
        <a href="{{ route('admin.kursi.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Kursi</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.kursi.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="jadwal_id" class="form-label">Jadwal <span class="text-danger">*</span></label>
                            <select class="form-control @error('jadwal_id') is-invalid @enderror" 
                                    id="jadwal_id" 
                                    name="jadwal_id" 
                                    required>
                                <option value="">Pilih Jadwal</option>
                                @foreach($jadwals as $jadwal)
                                <option value="{{ $jadwal->id }}" {{ old('jadwal_id') == $jadwal->id ? 'selected' : '' }}>
                                    {{ $jadwal->film->judul }} - {{ $jadwal->tanggal_formatted }} {{ $jadwal->jam_formatted }} - {{ $jadwal->studio }}
                                </option>
                                @endforeach
                            </select>
                            @error('jadwal_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kode_kursi" class="form-label">Kode Kursi <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('kode_kursi') is-invalid @enderror" 
                                       id="kode_kursi" 
                                       name="kode_kursi" 
                                       value="{{ old('kode_kursi') }}" 
                                       placeholder="Contoh: A1, B5, C10"
                                       required>
                                @error('kode_kursi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="">Pilih Status</option>
                                    <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="Dipesan" {{ old('status') == 'Dipesan' ? 'selected' : '' }}>Dipesan</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Kursi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Kursi</h6>
                </div>
                <div class="card-body">
                    <p><strong>Format Kode Kursi:</strong></p>
                    <ul class="list-unstyled">
                        <li>• Baris A: A1, A2, A3, ..., A10</li>
                        <li>• Baris B: B1, B2, B3, ..., B10</li>
                        <li>• Baris C: C1, C2, C3, ..., C10</li>
                        <li>• Baris D: D1, D2, D3, ..., D10</li>
                        <li>• Baris E: E1, E2, E3, ..., E10</li>
                    </ul>
                    <hr>
                    <p class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Pastikan kode kursi unik untuk setiap jadwal.
                    </p>
                    <p class="text-muted small">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Kursi dengan status "Dipesan" tidak bisa dipilih oleh pelanggan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection