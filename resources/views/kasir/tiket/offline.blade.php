@extends('layouts.app')

@section('title', 'Buat Tiket Offline - TIXKOM')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('kasir.dashboard') }}">Dashboard Kasir</a></li>
                    <li class="breadcrumb-item active">Tiket Offline</li>
                </ol>
            </nav>

            <div class="card">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-walking me-2"></i>Buat Tiket Offline
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Form untuk filter (GET request) -->
                    <form method="GET" action="{{ route('kasir.tiket.offline') }}" id="filterForm">
                        <!-- Step 1: Pilih Film -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">1. Pilih Film</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="film_id" class="form-label">Pilih Film</label>
                                    <select class="form-select" id="film_id" name="film_id" required 
                                            onchange="document.getElementById('filterForm').submit()">
                                        <option value="">-- Pilih Film --</option>
                                        @foreach($films as $film)
                                        <option value="{{ $film->id }}" 
                                            {{ request('film_id') == $film->id ? 'selected' : '' }}>
                                            {{ $film->judul }} - Rp {{ number_format($film->harga->nominal ?? 0, 0, ',', '.') }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        @if($selectedFilm)
                        <!-- Step 2: Pilih Jadwal -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">2. Pilih Jadwal</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="jadwal_id" class="form-label">Pilih Jadwal Tayang</label>
                                    <select class="form-select" id="jadwal_id" name="jadwal_id" required
                                            onchange="document.getElementById('filterForm').submit()">
                                        <option value="">-- Pilih Jadwal --</option>
                                        @foreach($jadwal as $jdw)
                                        <option value="{{ $jdw->id }}" 
                                            {{ request('jadwal_id') == $jdw->id ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::parse($jdw->tanggal)->format('d/m/Y') }} - 
                                            {{ \Carbon\Carbon::parse($jdw->jam)->format('H:i') }} (Studio {{ $jdw->studio }})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        @endif
                    </form>

                    <!-- Form untuk submit data (POST request) -->
                    @if($jadwal->count() > 0 && request('jadwal_id'))
                    <form action="{{ route('kasir.tiket.offline.store') }}" method="POST" id="submitForm">
                        @csrf
                        <input type="hidden" name="film_id" value="{{ request('film_id') }}">
                        <input type="hidden" name="jadwal_id" value="{{ request('jadwal_id') }}">

                        <!-- Step 3: Pilih Kursi -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">3. Pilih Kursi</h5>
                            
                            <!-- Info Jadwal -->
                            <div class="alert alert-info">
                                @php
                                    $selectedJadwal = $jadwal->firstWhere('id', request('jadwal_id'));
                                @endphp
                                @if($selectedJadwal)
                                <strong>Jadwal:</strong> 
                                {{ \Carbon\Carbon::parse($selectedJadwal->tanggal)->format('d F Y') }} - 
                                {{ \Carbon\Carbon::parse($selectedJadwal->jam)->format('H:i') }} | 
                                <strong>Studio:</strong> {{ $selectedJadwal->studio }} |
                                <strong>Harga:</strong> Rp {{ number_format($selectedFilm->harga->nominal ?? 0, 0, ',', '.') }}
                                @endif
                            </div>

                            <!-- Pilih Kursi -->
                            <div class="mb-3">
                                <label class="form-label">Pilih Kursi:</label>
                                <div class="border rounded p-3">
                                    <div class="screen bg-dark text-white text-center py-2 mb-3 rounded">
                                        L A Y A R
                                    </div>
                                    
                                    <div class="text-center">
                                        @php
                                            $rows = ['A', 'B', 'C', 'D', 'E'];
                                        @endphp
                                        
                                        @foreach($rows as $row)
                                        <div class="mb-2">
                                            <strong class="me-2">{{ $row }}</strong>
                                            @for($i = 1; $i <= 10; $i++)
                                                @php
                                                    $kodeKursi = $row . $i;
                                                    $kursiData = $kursi->firstWhere('kode_kursi', $kodeKursi);
                                                    $isAvailable = $kursiData && $kursiData->status == 'Tersedia';
                                                @endphp
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="kursi_id[]" 
                                                           value="{{ $kursiData ? $kursiData->id : '' }}" 
                                                           id="seat-{{ $kodeKursi }}"
                                                           {{ !$isAvailable ? 'disabled' : '' }}>
                                                    <label class="form-check-label {{ !$isAvailable ? 'text-muted' : '' }}" 
                                                           for="seat-{{ $kodeKursi }}">
                                                        {{ $i }}
                                                    </label>
                                                </div>
                                            @endfor
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Keterangan -->
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-square text-success me-1"></i> Tersedia
                                        <i class="fas fa-square text-danger ms-3 me-1"></i> Terisi
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Data Pelanggan & Pembayaran -->
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">4. Data Pelanggan & Pembayaran</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                                    <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" 
                                           value="{{ old('nama_pelanggan') }}" required placeholder="Masukkan nama pelanggan">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Metode Pembayaran</label>
                                    <div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran" 
                                                   id="cash" value="Cash" {{ old('metode_pembayaran', 'Cash') == 'Cash' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="cash">
                                                <i class="fas fa-money-bill-wave me-2"></i>Cash
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran" 
                                                   id="ewallet" value="E-Wallet" {{ old('metode_pembayaran') == 'E-Wallet' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="ewallet">
                                                <i class="fas fa-wallet me-2"></i>E-Wallet
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="metode_pembayaran" 
                                                   id="transfer" value="Transfer" {{ old('metode_pembayaran') == 'Transfer' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="transfer">
                                                <i class="fas fa-exchange-alt me-2"></i>Transfer
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-check me-2"></i>Buat Tiket & Cetak
                            </button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>

            <!-- Quick Navigation -->
            @if($selectedFilm || request('film_id') || request('jadwal_id'))
            <div class="card mt-3">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <a href="{{ route('kasir.tiket.offline') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-redo me-1"></i>Ulang dari Awal
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('kasir.tiket.offline') }}?film_id={{ request('film_id') }}" 
                               class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-film me-1"></i>Ganti Film
                            </a>
                        </div>
                        @if(request('jadwal_id'))
                        <div class="col-md-3">
                            <a href="{{ route('kasir.tiket.offline') }}?film_id={{ request('film_id') }}&jadwal_id={{ request('jadwal_id') }}" 
                               class="btn btn-outline-info btn-sm">
                                <i class="fas fa-chair me-1"></i>Pilih Kursi Lagi
                            </a>
                        </div>
                        @endif
                        <div class="col-md-3">
                            <a href="{{ route('kasir.dashboard') }}" class="btn btn-outline-dark btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.screen {
    background: linear-gradient(to bottom, #6c757d, #495057);
    font-weight: bold;
    letter-spacing: 3px;
}
.form-check-input:disabled + .form-check-label {
    color: #6c757d !important;
    text-decoration: line-through;
}
</style>

<script>
// Simple validation untuk memastikan kursi dipilih
document.addEventListener('DOMContentLoaded', function() {
    const submitForm = document.getElementById('submitForm');
    
    if (submitForm) {
        submitForm.addEventListener('submit', function(e) {
            const selectedSeats = document.querySelectorAll('input[name="kursi_id[]"]:checked');
            if (selectedSeats.length === 0) {
                e.preventDefault();
                alert('Pilih minimal 1 kursi!');
                return false;
            }
        });
    }

    // Auto focus pada nama pelanggan ketika sampai di step 4
    @if($jadwal->count() > 0 && request('jadwal_id'))
    const namaPelangganInput = document.getElementById('nama_pelanggan');
    if (namaPelangganInput) {
        namaPelangganInput.focus();
    }
    @endif
});
</script>
@endsection