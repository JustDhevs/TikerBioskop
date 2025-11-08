@extends('layouts.admin')

@section('title', 'Edit Film - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Film</h1>
        <a href="{{ route('admin.film.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Film</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.film.update', $film->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="judul" class="form-label">Judul Film <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('judul') is-invalid @enderror" 
                                       id="judul" 
                                       name="judul" 
                                       value="{{ old('judul', $film->judul) }}" 
                                       required>
                                @error('judul')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="genre" class="form-label">Genre <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('genre') is-invalid @enderror" 
                                       id="genre" 
                                       name="genre" 
                                       value="{{ old('genre', $film->genre) }}" 
                                       required>
                                @error('genre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="durasi" class="form-label">Durasi (menit) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control @error('durasi') is-invalid @enderror" 
                                       id="durasi" 
                                       name="durasi" 
                                       value="{{ old('durasi', $film->durasi) }}" 
                                       required>
                                @error('durasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="harga_id" class="form-label">Harga <span class="text-danger">*</span></label>
                                <select class="form-control @error('harga_id') is-invalid @enderror" 
                                        id="harga_id" 
                                        name="harga_id" 
                                        required>
                                    <option value="">Pilih Harga</option>
                                    @foreach($harga as $h)
                                    <option value="{{ $h->id }}" {{ old('harga_id', $film->harga_id) == $h->id ? 'selected' : '' }}>
                                        {{ $h->nama_type }} - Rp {{ number_format($h->nominal, 0, ',', '.') }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('harga_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="">Pilih Status</option>
                                <option value="Play Now" {{ old('status', $film->status) == 'Play Now' ? 'selected' : '' }}>Play Now</option>
                                <option value="Coming Soon" {{ old('status', $film->status) == 'Coming Soon' ? 'selected' : '' }}>Coming Soon</option>
                                <option value="History" {{ old('status', $film->status) == 'History' ? 'selected' : '' }}>History</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="sinopsis" class="form-label">Sinopsis <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('sinopsis') is-invalid @enderror" 
                                      id="sinopsis" 
                                      name="sinopsis" 
                                      rows="4" 
                                      required>{{ old('sinopsis', $film->sinopsis) }}</textarea>
                            @error('sinopsis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="poster" class="form-label">Poster Film</label>
                            @if($film->poster)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $film->poster) }}" 
                                         alt="{{ $film->judul }}" 
                                         class="img-thumbnail"
                                         width="150">
                                    <br>
                                    <small class="text-muted">Poster saat ini</small>
                                </div>
                            @endif
                            <input type="file" 
                                   class="form-control @error('poster') is-invalid @enderror" 
                                   id="poster" 
                                   name="poster"
                                   accept="image/*">
                            @error('poster')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah poster.</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Film
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Film</h6>
                </div>
                <div class="card-body">
                    @if($film->poster)
                    <div class="text-center mb-3">
                        <img src="{{ asset('storage/' . $film->poster) }}" 
                             alt="{{ $film->judul }}" 
                             class="img-fluid rounded"
                             style="max-height: 200px;">
                    </div>
                    @endif
                    <p><strong>Dibuat:</strong> {{ $film->created_at->translatedFormat('d F Y') }}</p>
                    <p><strong>Diupdate:</strong> {{ $film->updated_at->translatedFormat('d F Y') }}</p>
                    <hr>
                    <p class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Mengubah status film akan mempengaruhi tampilan di website.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection