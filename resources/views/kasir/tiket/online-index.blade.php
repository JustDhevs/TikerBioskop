@extends('layouts.app')

@section('title', 'Tiket Online - TIXKOM')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-12">

            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('kasir.dashboard') }}">Dashboard Kasir</a>
                    </li>
                    <li class="breadcrumb-item active">Tiket Online</li>
                </ol>
            </nav>

            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-laptop me-2"></i>
                        Tiket Online - Menunggu Pembayaran
                    </h3>
                </div>

                <div class="card-body">

                    @if ($pemesanan->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Pelanggan</th>
                                    <th>Film</th>
                                    <th>Jadwal</th>
                                    <th>Kursi</th>
                                    <th>Total</th>
                                    <th>Tgl Pesan</th>
                                    <th>Bukti</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pemesanan as $pesan)
                                    @php
                                        $bukti = $pesan->pembayaran->bukti_pembayaran ?? null;
                                    @endphp

                                    <tr>
                                        <td><strong>{{ $pesan->kode_pemesanan }}</strong></td>

                                        <td>
                                            {{ $pesan->user->nama }}<br>
                                            <small class="text-muted">{{ $pesan->user->email }}</small>
                                        </td>

                                        <td>
                                            <strong>{{ $pesan->jadwal->film->judul }}</strong><br>
                                            <small class="text-muted">{{ $pesan->jadwal->film->genre }}</small>
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($pesan->jadwal->tanggal)->format('d/m/Y') }}<br>
                                            <small class="text-muted">
                                                {{ $pesan->jadwal->jam }} - Studio {{ $pesan->jadwal->studio }}
                                            </small>
                                        </td>

                                        <td>
                                            @foreach ($pesan->kursi as $kursi)
                                                <span class="badge bg-primary">{{ $kursi->kode_kursi }}</span>
                                            @endforeach
                                        </td>

                                        <td>
                                            <strong>Rp {{ number_format($pesan->total_harga, 0, ',', '.') }}</strong>
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($pesan->tanggal_pesan)->format('d/m/Y H:i') }}
                                        </td>

                                        {{-- Bukti Pembayaran --}}
                                        <td>
                                            @if ($bukti)
                                                {{-- Hapus --}}
                                                <form action="{{ route('kasir.tiket.destroy', $pesan->id) }}" method="POST" class="d-inline"
                                                    onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>

                                                <button class="btn btn-sm btn-info"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#buktiModal{{ $pesan->id }}">
                                                    Lihat
                                                </button>

                                                {{-- Modal Bukti --}}
                                                <div class="modal fade" id="buktiModal{{ $pesan->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Bukti Pembayaran</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body text-center">
                                                                <img src="{{ asset('storage/' . $bukti) }}"
                                                                     class="img-fluid rounded border"
                                                                     alt="Bukti Pembayaran">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="badge bg-secondary">Belum Upload</span>
                                            @endif
                                        </td>

                                        {{-- Aksi --}}
                                        <td>
                                            <div class="btn-group">
                                                {{-- Proses --}}
                                                <button type="button"
                                                        class="btn btn-success btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#prosesModal{{ $pesan->id }}">
                                                    <i class="fas fa-cash-register me-1"></i> Proses
                                                </button>

                                                {{-- Cetak --}}
                                                <a href="{{ route('kasir.tiket.cetak', $pesan->id) }}"
                                                   class="btn btn-primary btn-sm"
                                                   target="_blank">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                            </div>

                                            {{-- Modal Proses --}}
                                            <div class="modal fade" id="prosesModal{{ $pesan->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">

                                                        <div class="modal-header bg-success text-white">
                                                            <h5 class="modal-title">Proses Pembayaran</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <form action="{{ route('kasir.tiket.proses', $pesan->id) }}" method="POST">
                                                            @csrf
                                                            <div class="modal-body">

                                                                {{-- Detail Pesanan --}}
                                                                <div class="p-3 rounded mb-3" style="background:#d9f2ff;">
                                                                    <h6 class="fw-bold">Detail Pesanan</h6>
                                                                    <div class="row">
                                                                        <div class="col-5 fw-bold">Kode:</div>
                                                                        <div class="col-7">{{ $pesan->kode_pemesanan }}</div>

                                                                        <div class="col-5 fw-bold">Pelanggan:</div>
                                                                        <div class="col-7">{{ $pesan->user->nama }}</div>

                                                                        <div class="col-5 fw-bold">Film:</div>
                                                                        <div class="col-7">{{ $pesan->jadwal->film->judul }}</div>

                                                                        <div class="col-5 fw-bold">Total:</div>
                                                                        <div class="col-7">Rp {{ number_format($pesan->total_harga, 0, ',', '.') }}</div>
                                                                    </div>
                                                                </div>

                                                                {{-- Bukti Pembayaran --}}
                                                                <h6 class="fw-bold mb-2">Bukti Pembayaran User</h6>
                                                                @if ($bukti)
                                                                    <div class="text-center mb-3">
                                                                        <img src="{{ asset('storage/' . $bukti) }}" 
                                                                             alt="Bukti Pembayaran" width="200">
                                                                    </div>
                                                                    <p class="text-success fw-bold text-center">
                                                                        User telah mengupload bukti pembayaran.
                                                                    </p>
                                                                @else
                                                                    <div class="alert alert-warning text-center">
                                                                        User belum mengupload bukti pembayaran.
                                                                    </div>
                                                                @endif

                                                                <hr>

                                                                {{-- Metode Pembayaran --}}
                                                                <h6 class="fw-bold mb-2">Pilih Metode Pembayaran</h6>
                                                                <div class="form-check mb-2">
                                                                    <input class="form-check-input" type="radio" name="metode_pembayaran" value="Cash" required>
                                                                    <label class="form-check-label">💵 Cash — Pembayaran tunai di loket</label>
                                                                </div>
                                                                <div class="form-check mb-2">
                                                                    <input class="form-check-input" type="radio" name="metode_pembayaran" value="E-Wallet">
                                                                    <label class="form-check-label">🔵 E-Wallet — Transfer digital</label>
                                                                </div>
                                                                <div class="form-check mb-3">
                                                                    <input class="form-check-input" type="radio" name="metode_pembayaran" value="Transfer">
                                                                    <label class="form-check-label">🔁 Transfer Bank — Transfer rekening</label>
                                                                </div>

                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">✖ Batal</button>
                                                                <button type="submit" class="btn btn-success">✔ Konfirmasi Pembayaran</button>
                                                            </div>
                                                        </form>

                                                    </div>
                                                </div>
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h4 class="text-success">Tidak ada tiket menunggu pembayaran</h4>
                        <p class="text-muted">Semua pesanan online sudah diproses.</p>
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
