@extends('layouts.admin')

@section('title', 'Edit Harga - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Harga</h1>
        <a href="{{ route('admin.harga.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Harga</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.harga.update', $harga->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_type" class="form-label">Tipe Harga <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nama_type') is-invalid @enderror" 
                                   id="nama_type" 
                                   name="nama_type" 
                                   value="{{ old('nama_type', $harga->nama_type) }}" 
                                   placeholder="Contoh: Regular, VIP, VVIP"
                                   required>
                            @error('nama_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nominal" class="form-label">Nominal Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" 
                                       class="form-control @error('nominal') is-invalid @enderror" 
                                       id="nominal" 
                                       name="nominal" 
                                       value="{{ old('nominal', $harga->nominal) }}" 
                                       min="0"
                                       step="1000"
                                       required>
                                @error('nominal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Harga dalam Rupiah (tanpa titik atau koma)</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Harga
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Harga</h6>
                </div>
                <div class="card-body">
                    <p><strong>Dibuat:</strong> {{ $harga->created_at->translatedFormat('d F Y H:i') }}</p>
                    <p><strong>Diupdate:</strong> {{ $harga->updated_at->translatedFormat('d F Y H:i') }}</p>
                    <p><strong>Jumlah Film:</strong> 
                        <span class="badge bg-primary">{{ $harga->films_count }}</span>
                    </p>
                    <hr>
                    @if($harga->films_count > 0)
                    <div class="alert alert-warning">
                        <small>
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Harga ini digunakan oleh {{ $harga->films_count }} film. 
                            Perubahan akan mempengaruhi semua film terkait.
                        </small>
                    </div>
                    @else
                    <div class="alert alert-info">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Harga ini belum digunakan oleh film manapun.
                        </small>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Film yang menggunakan harga ini -->
            @if($harga->films_count > 0)
            <div class="card shadow mt-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Film Terkait</h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($harga->films->take(3) as $film)
                        <a href="{{ route('admin.film.show', $film->id) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex align-items-center">
                                <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/40x50?text=No+Poster' }}" 
                                     alt="{{ $film->judul }}" 
                                     class="rounded me-2" 
                                     width="30" 
                                     height="40"
                                     style="object-fit: cover;">
                                <div>
                                    <strong class="small">{{ Str::limit($film->judul, 20) }}</strong><br>
                                    <small class="text-muted">{{ $film->status }}</small>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    @if($harga->films_count > 3)
                    <div class="text-center mt-2">
                        <a href="{{ route('admin.film.index') }}?harga_id={{ $harga->id }}" 
                           class="btn btn-sm btn-outline-primary">
                            Lihat Semua {{ $harga->films_count }} Film
                        </a>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection