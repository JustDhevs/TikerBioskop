@extends('layouts.admin')

@section('title', 'Kelola Jadwal - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Jadwal</h1>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Jadwal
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
            <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Tayang</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Film</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Studio</th>
                            <th>Kursi Tersedia</th>
                            <th>Status Film</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwal as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $item->film->poster ? asset('storage/' . $item->film->poster) : 'https://via.placeholder.com/40x50?text=No+Poster' }}" 
                                         alt="{{ $item->film->judul }}" 
                                         class="rounded me-2" 
                                         width="30" 
                                         height="40"
                                         style="object-fit: cover;">
                                    <div>
                                        <strong>{{ Str::limit($item->film->judul, 25) }}</strong><br>
                                        <small class="text-muted">{{ $item->film->genre }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->tanggal_formatted }}</td>
                            <td>{{ $item->jam_formatted }}</td>
                            <td>{{ $item->studio }}</td>
                            <td>
                                @php
                                    $available = $item->kursi->where('status', 'Tersedia')->count();
                                    $total = $item->kursi->count();
                                @endphp
                                <span class="badge {{ $available > 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $available }}/{{ $total }}
                                </span>
                            </td>
                            <td>
                                @if($item->film->status == 'Play Now')
                                    <span class="badge bg-success">{{ $item->film->status }}</span>
                                @elseif($item->film->status == 'Coming Soon')
                                    <span class="badge bg-warning text-dark">{{ $item->film->status }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ $item->film->status }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.jadwal.show', $item->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.jadwal.edit', $item->id) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.jadwal.destroy', $item->id) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus jadwal ini?')">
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