@extends('layouts.admin')

@section('title', 'Detail Harga - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Harga</h1>
        <div>
            <a href="{{ route('admin.harga.edit', $harga->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('admin.harga.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Harga</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary text-white rounded p-4">
                            <h2 class="mb-1">{{ $harga->nama_type }}</h2>
                            <h3 class="mb-0">Rp {{ number_format($harga->nominal, 0, ',', '.') }}</h3>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Dibuat:</strong> {{ $harga->created_at->translatedFormat('d F Y H:i') }}</p>
                            <p><strong>Diupdate:</strong> {{ $harga->updated_at->translatedFormat('d F Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Jumlah Film:</strong> 
                                <span class="badge bg-primary">{{ $harga->films_count }}</span>
                            </p>
                            <p><strong>Status:</strong> 
                                @if($harga->films_count > 0)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <!-- Statistik -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Statistik</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <h4 class="text-primary">{{ $filmStats['play_now'] }}</h4>
                                <small class="text-muted">Film Play Now</small>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <h4 class="text-warning">{{ $filmStats['coming_soon'] }}</h4>
                                <small class="text-muted">Film Coming Soon</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.film.create') }}?harga_id={{ $harga->id }}" 
                       class="btn btn-outline-primary btn-sm w-100 mb-2">
                        <i class="fas fa-plus me-1"></i>Tambah Film dengan Harga Ini
                    </a>
                    <a href="{{ route('admin.film.index') }}?harga_id={{ $harga->id }}" 
                       class="btn btn-outline-info btn-sm w-100">
                        <i class="fas fa-film me-1"></i>Lihat Film Terkait
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Film yang menggunakan harga ini -->
    @if($harga->films_count > 0)
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Film dengan Harga {{ $harga->nama_type }}</h6>
                    <span class="badge bg-primary">{{ $harga->films_count }} Film</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Poster</th>
                                    <th>Judul Film</th>
                                    <th>Genre</th>
                                    <th>Status</th>
                                    <th>Tanggal Tayang</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($harga->films as $film)
                                <tr>
                                    <td>
                                        <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/50x60?text=No+Poster' }}" 
                                             alt="{{ $film->judul }}" 
                                             class="rounded"
                                             width="40" 
                                             height="50"
                                             style="object-fit: cover;">
                                    </td>
                                    <td>
                                        <strong>{{ $film->judul }}</strong><br>
                                        <small class="text-muted">{{ Str::limit($film->sinopsis, 40) }}</small>
                                    </td>
                                    <td>{{ $film->genre }}</td>
                                    <td>
                                        @if($film->status == 'Play Now')
                                            <span class="badge bg-success">{{ $film->status }}</span>
                                        @elseif($film->status == 'Coming Soon')
                                            <span class="badge bg-warning text-dark">{{ $film->status }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $film->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($film->jadwal->count() > 0)
                                            {{ $film->jadwal->first()->tanggal_formatted }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.film.show', $film->id) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-film fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum Ada Film</h4>
                    <p class="text-muted">Harga ini belum digunakan oleh film manapun.</p>
                    <a href="{{ route('admin.film.create') }}?harga_id={{ $harga->id }}" 
                       class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Film Pertama
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection