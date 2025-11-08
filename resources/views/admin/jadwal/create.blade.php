@extends('layouts.admin')

@section('title', 'Tambah Jadwal - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Jadwal</h1>
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Jadwal</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.jadwal.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="film_id" class="form-label">Film <span class="text-danger">*</span></label>
                            <select class="form-control @error('film_id') is-invalid @enderror" 
                                    id="film_id" 
                                    name="film_id" 
                                    required>
                                <option value="">Pilih Film</option>
                                @foreach($films as $film)
                                <option value="{{ $film->id }}" {{ old('film_id', request('film_id')) == $film->id ? 'selected' : '' }}>
                                    {{ $film->judul }} ({{ $film->status }})
                                </option>
                                @endforeach
                            </select>
                            @error('film_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal" class="form-label">Tanggal Tayang <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control @error('tanggal') is-invalid @enderror" 
                                       id="tanggal" 
                                       name="tanggal" 
                                       value="{{ old('tanggal') }}" 
                                       min="{{ date('Y-m-d') }}"
                                       required>
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="jam" class="form-label">Jam Tayang <span class="text-danger">*</span></label>
                                <input type="time" 
                                       class="form-control @error('jam') is-invalid @enderror" 
                                       id="jam" 
                                       name="jam" 
                                       value="{{ old('jam') }}" 
                                       required>
                                @error('jam')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="studio" class="form-label">Studio <span class="text-danger">*</span></label>
                            <select class="form-control @error('studio') is-invalid @enderror" 
                                    id="studio" 
                                    name="studio" 
                                    required>
                                <option value="">Pilih Studio</option>
                                <option value="Studio 1" {{ old('studio') == 'Studio 1' ? 'selected' : '' }}>Studio 1</option>
                                <option value="Studio 2" {{ old('studio') == 'Studio 2' ? 'selected' : '' }}>Studio 2</option>
                                <option value="Studio 3" {{ old('studio') == 'Studio 3' ? 'selected' : '' }}>Studio 3</option>
                                <option value="Studio VIP" {{ old('studio') == 'Studio VIP' ? 'selected' : '' }}>Studio VIP</option>
                            </select>
                            @error('studio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Jadwal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
                </div>
                <div class="card-body">
                    <p><strong>Kapasitas Studio:</strong></p>
                    <ul class="list-unstyled">
                        <li>Studio 1: 50 kursi</li>
                        <li>Studio 2: 50 kursi</li>
                        <li>Studio 3: 50 kursi</li>
                        <li>Studio VIP: 30 kursi</li>
                    </ul>
                    <hr>
                    <p class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Sistem akan otomatis membuat kursi sesuai kapasitas studio.
                    </p>
                    <p class="text-muted small">
                        <i class="fas fa-clock me-1"></i>
                        Pastikan tidak ada jadwal yang bentrok di studio yang sama.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tanggalInput = document.getElementById('tanggal');
    const today = new Date().toISOString().split('T')[0];
    tanggalInput.min = today;
});
</script>
@endsection