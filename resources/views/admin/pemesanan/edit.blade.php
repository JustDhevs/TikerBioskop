@extends('layouts.admin')

@section('title', 'Edit Status Pemesanan - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Status Pemesanan</h1>
        <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ubah Status Pemesanan</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.pemesanan.update', $pemesanan->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Kode Pemesanan</label>
                            <input type="text" class="form-control" value="{{ $pemesanan->kode_pemesanan }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Film</label>
                            <input type="text" class="form-control" value="{{ $pemesanan->jadwal->film->judul }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="Menunggu" {{ $pemesanan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="Dibayar" {{ $pemesanan->status == 'Dibayar' ? 'selected' : '' }}>Dibayar</option>
                                <option value="Dibatalkan" {{ $pemesanan->status == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pemesanan</h6>
                </div>
                <div class="card-body">
                    <p><strong>Pelanggan:</strong> {{ $pemesanan->user ? $pemesanan->user->nama : 'Offline' }}</p>
                    <p><strong>Tanggal:</strong> {{ $pemesanan->jadwal->tanggal_formatted }}</p>
                    <p><strong>Jam:</strong> {{ $pemesanan->jadwal->jam_formatted }}</p>
                    <p><strong>Studio:</strong> {{ $pemesanan->jadwal->studio }}</p>
                    <p><strong>Kursi:</strong> 
                        @foreach($pemesanan->kursi as $kursi)
                            <span class="badge bg-secondary">{{ $kursi->kode_kursi }}</span>
                        @endforeach
                    </p>
                    <p><strong>Total:</strong> Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection