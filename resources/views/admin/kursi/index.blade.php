@extends('layouts.admin')

@section('title', 'Kelola Kursi - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Kursi</h1>
        <a href="{{ route('admin.kursi.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Kursi
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Kursi</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.kursi.index') }}">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="jadwal_id" class="form-label">Pilih Jadwal</label>
                        <select class="form-control" id="jadwal_id" name="jadwal_id">
                            <option value="">Semua Jadwal</option>
                            @foreach($jadwals as $jadwal)
                            <option value="{{ $jadwal->id }}" {{ request('jadwal_id') == $jadwal->id ? 'selected' : '' }}>
                                {{ $jadwal->film->judul }} - {{ $jadwal->tanggal_formatted }} {{ $jadwal->jam_formatted }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="status" class="form-label">Status Kursi</label>
                        <select class="form-control" id="status" name="status">
                            <option value="">Semua Status</option>
                            <option value="Tersedia" {{ request('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="Dipesan" {{ request('status') == 'Dipesan' ? 'selected' : '' }}>Dipesan</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                        <a href="{{ route('admin.kursi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-sync me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kursi</h6>
            @if(request('jadwal_id'))
                <span class="badge bg-primary">{{ $kursi->count() }} Kursi</span>
            @endif
        </div>
        <div class="card-body">
            @if($kursi->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Kode Kursi</th>
                                <th>Film & Jadwal</th>
                                <th>Studio</th>
                                <th>Status</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kursi as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->kode_kursi }}</strong>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $item->jadwal->film->judul }}</strong><br>
                                        <small class="text-muted">
                                            {{ $item->jadwal->tanggal_formatted }} {{ $item->jadwal->jam_formatted }}
                                        </small>
                                    </div>
                                </td>
                                <td>{{ $item->jadwal->studio }}</td>
                                <td>
                                    @if($item->status == 'Tersedia')
                                        <span class="badge bg-success">{{ $item->status }}</span>
                                    @else
                                        <span class="badge bg-danger">{{ $item->status }}</span>
                                    @endif
                                </td>
                                <td>{{ $item->created_at->translatedFormat('d M Y H:i') }}</td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.kursi.edit', $item->id) }}" 
                                           class="btn btn-sm btn-warning" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.kursi.destroy', $item->id) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Hapus kursi ini?')">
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
            @else
                <div class="text-center py-5">
                    <i class="fas fa-chair fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Tidak Ada Kursi</h4>
                    <p class="text-muted">
                        @if(request('jadwal_id') || request('status'))
                            Tidak ada kursi yang sesuai dengan filter yang dipilih.
                        @else
                            Belum ada kursi yang dibuat.
                        @endif
                    </p>
                    <a href="{{ route('admin.kursi.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Kursi
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection