@extends('layouts.admin')

@section('title', 'Edit Jadwal - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Jadwal</h1>
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Jadwal</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="film_id" class="form-label">Film <span class="text-danger">*</span></label>
                            <select class="form-control @error('film_id') is-invalid @enderror" 
                                    id="film_id" 
                                    name="film_id" 
                                    required>
                                <option value="">Pilih Film</option>
                                @foreach($films as $film)
                                <option value="{{ $film->id }}" {{ old('film_id', $jadwal->film_id) == $film->id ? 'selected' : '' }}>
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
                                       value="{{ old('tanggal', $jadwal->tanggal) }}" 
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
                                       value="{{ old('jam', $jadwal->jam) }}" 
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
                                <option value="Studio 1" {{ old('studio', $jadwal->studio) == 'Studio 1' ? 'selected' : '' }}>Studio 1</option>
                                <option value="Studio 2" {{ old('studio', $jadwal->studio) == 'Studio 2' ? 'selected' : '' }}>Studio 2</option>
                                <option value="Studio 3" {{ old('studio', $jadwal->studio) == 'Studio 3' ? 'selected' : '' }}>Studio 3</option>
                                <option value="Studio VIP" {{ old('studio', $jadwal->studio) == 'Studio VIP' ? 'selected' : '' }}>Studio VIP</option>
                            </select>
                            @error('studio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Jadwal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Jadwal</h6>
                </div>
                <div class="card-body">
                    <p><strong>Film:</strong> {{ $jadwal->film->judul }}</p>
                    <p><strong>Status Film:</strong> 
                        @if($jadwal->film->status == 'Play Now')
                            <span class="badge bg-success">{{ $jadwal->film->status }}</span>
                        @elseif($jadwal->film->status == 'Coming Soon')
                            <span class="badge bg-warning text-dark">{{ $jadwal->film->status }}</span>
                        @else
                            <span class="badge bg-secondary">{{ $jadwal->film->status }}</span>
                        @endif
                    </p>
                    <p><strong>Kursi Tersedia:</strong> 
                        @php
                            $available = $jadwal->kursi->where('status', 'Tersedia')->count();
                            $total = $jadwal->kursi->count();
                        @endphp
                        <span class="badge {{ $available > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $available }}/{{ $total }}
                        </span>
                    </p>
                    <hr>
                    <p><strong>Dibuat:</strong> {{ $jadwal->created_at->translatedFormat('d F Y H:i') }}</p>
                    <p><strong>Diupdate:</strong> {{ $jadwal->updated_at->translatedFormat('d F Y H:i') }}</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.kursi.index') }}?jadwal_id={{ $jadwal->id }}" 
                       class="btn btn-outline-primary btn-sm w-100 mb-2">
                        <i class="fas fa-chair me-1"></i>Kelola Kursi
                    </a>
                    <a href="{{ route('admin.film.show', $jadwal->film_id) }}" 
                       class="btn btn-outline-info btn-sm w-100">
                        <i class="fas fa-film me-1"></i>Lihat Film
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection