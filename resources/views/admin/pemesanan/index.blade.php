@extends('layouts.admin')

@section('title', 'Kelola Pemesanan - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Pemesanan</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Semua Pemesanan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Film</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Kursi</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pemesanan as $pesan)
                        <tr>
                            <td>
                                <strong>{{ $pesan->kode_pemesanan }}</strong>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $pesan->jadwal->film->poster ? asset('storage/' . $pesan->jadwal->film->poster) : 'https://via.placeholder.com/40x50?text=No+Poster' }}" 
                                         alt="{{ $pesan->jadwal->film->judul }}" 
                                         class="rounded me-2" 
                                         width="30" 
                                         height="40"
                                         style="object-fit: cover;">
                                    <div>
                                        <strong>{{ Str::limit($pesan->jadwal->film->judul, 20) }}</strong><br>
                                        <small class="text-muted">{{ $pesan->jadwal->studio }} - {{ $pesan->jadwal->jam_formatted }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($pesan->user)
                                    {{ $pesan->user->nama }}<br>
                                    <small class="text-muted">{{ $pesan->user->email }}</small>
                                @else
                                    <span class="text-muted">Offline Customer</span>
                                @endif
                            </td>
                            <td>{{ $pesan->tanggal_pesan_formatted }}</td>
                            <td class="text-center">
                                <span class="badge bg-secondary">{{ $pesan->kursi->count() }}</span>
                            </td>
                            <td class="text-success fw-bold">Rp {{ number_format($pesan->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if($pesan->status == 'Dibayar')
                                    <span class="badge bg-success">{{ $pesan->status }}</span>
                                @elseif($pesan->status == 'Menunggu')
                                    <span class="badge bg-warning text-dark">{{ $pesan->status }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $pesan->status }}</span>
                                @endif
                            </td>
                                                        <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.pemesanan.show', $pesan->id) }}" 
                                    class="btn btn-sm btn-info" 
                                    title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.pemesanan.edit', $pesan->id) }}" 
                                    class="btn btn-sm btn-warning" 
                                    title="Edit Status">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.pemesanan.destroy', $pesan->id) }}" 
                                        method="POST" 
                                        class="d-inline"
                                        onsubmit="return confirm('Hapus pemesanan ini?')">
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

@push('styles')
<style>
    .table img {
        max-width: 30px;
        height: 40px;
        object-fit: cover;
    }
</style>
@endpush