@extends('layouts.admin')

@section('title', 'Kelola Film - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Film</h1>
        <a href="{{ route('admin.film.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Film
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Film</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Poster</th>
                            <th>Judul</th>
                            <th>Genre</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($films as $film)
                        <tr>
                            <td>
                                <img src="{{ $film->poster ? asset('storage/' . $film->poster) : 'https://via.placeholder.com/60x80?text=No+Poster' }}" 
                                     alt="{{ $film->judul }}" 
                                     class="rounded"
                                     width="60" 
                                     height="80"
                                     style="object-fit: cover;">
                            </td>
                            <td>
                                <strong>{{ $film->judul }}</strong><br>
                                <small class="text-muted">{{ Str::limit($film->sinopsis, 50) }}</small>
                            </td>
                            <td>{{ $film->genre }}</td>
                            <td>{{ $film->durasi }} menit</td>
                            <td>
                                @if($film->status == 'Play Now')
                                    <span class="badge bg-success">{{ $film->status }}</span>
                                @elseif($film->status == 'Coming Soon')
                                    <span class="badge bg-warning text-dark">{{ $film->status }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $film->status }}</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($film->harga->nominal, 0, ',', '.') }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.film.show', $film->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.film.edit', $film->id) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.film.destroy', $film->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus film ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection