@extends('layouts.admin')

@section('title', 'Detail Film - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Film</h1>
        <div>
            <a href="{{ route('admin.film.edit', $film->id) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="{{ route('admin.film.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/300x400?text=No+Poster' }}" 
                         alt="{{ $film->judul }}" 
                         class="img-fluid rounded mb-3"
                         style="max-height: 400px;">
                    
                    <h4>{{ $film->judul }}</h4>
                    <p>
                        @if($film->status == 'Play Now')
                            <span class="badge bg-success">{{ $film->status }}</span>
                        @elseif($film->status == 'Coming Soon')
                            <span class="badge bg-warning text-dark">{{ $film->status }}</span>
                        @else
                            <span class="badge bg-secondary">{{ $film->status }}</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
                </div>
                <div class="card-body">
                    <p><strong>Genre:</strong> {{ $film->genre }}</p>
                    <p><strong>Durasi:</strong> {{ $film->durasi }} menit</p>
                    <p><strong>Harga:</strong> Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</p>
                    <p><strong>Tipe Harga:</strong> {{ $film->harga->nama_type }}</p>
                    <hr>
                    <p><strong>Dibuat:</strong> {{ $film->created_at->translatedFormat('d F Y H:i') }}</p>
                    <p><strong>Diupdate:</strong> {{ $film->updated_at->translatedFormat('d F Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sinopsis</h6>
                </div>
                <div class="card-body">
                    <p>{{ $film->sinopsis }}</p>
                </div>
            </div>

            <!-- Jadwal Tayang -->
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Jadwal Tayang</h6>
                    <a href="{{ route('admin.jadwal.create') }}?film_id={{ $film->id }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i>Tambah Jadwal
                    </a>
                </div>
                <div class="card-body">
                    @if($film->jadwal->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jam</th>
                                        <th>Studio</th>
                                        <th>Kursi Tersedia</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($film->jadwal as $jadwal)
                                    <tr>
                                        <td>{{ $jadwal->tanggal_formatted }}</td>
                                        <td>{{ $jadwal->jam_formatted }}</td>
                                        <td>{{ $jadwal->studio }}</td>
                                        <td>
                                            @php
                                                $available = $jadwal->kursi->where('status', 'Tersedia')->count();
                                                $total = $jadwal->kursi->count();
                                            @endphp
                                            <span class="badge {{ $available > 0 ? 'bg-success' : 'bg-danger' }}">
                                                {{ $available }}/{{ $total }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" 
                                               class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada jadwal tayang untuk film ini.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection