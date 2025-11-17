@extends('layouts.app')

@section('title', 'Pembayaran - TIXKOM')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pemesanan.riwayat') }}">Riwayat</a></li>
                    <li class="breadcrumb-item active">Pembayaran</li>
                </ol>
            </nav>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title mb-0">
                                <i class="fas fa-credit-card me-2"></i>Metode Pembayaran
                            </h3>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('pembayaran.proses', $pemesanan->id) }}" id="paymentForm"enctype="multipart/form-data">
                                @csrf

                                <!-- Order Summary -->
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">Detail Pemesanan:</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Film:</strong> {{ $pemesanan->jadwal->film->judul }}<br>
                                            <strong>Tanggal:</strong> {{ $pemesanan->jadwal->tanggal_formatted }}<br>
                                            <strong>Jam:</strong> {{ $pemesanan->jadwal->jam_formatted }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Studio:</strong> {{ $pemesanan->jadwal->studio }}<br>
                                            <strong>Kursi:</strong> 
                                                @foreach($pemesanan->kursi as $kursi)
                                                    <span class="badge bg-secondary">{{ $kursi->kode_kursi }}</span>
                                                @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
    <label class="form-label fw-bold">Pilih Metode Pembayaran <span class="text-danger">*</span></label>

                                    <div class="border rounded p-3">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input metodeRadio" type="radio" name="metode_pembayaran"
                                                id="cash" value="Cash" checked>
                                            <label class="form-check-label" for="cash">
                                                <i class="fas fa-money-bill-wave me-2 text-success"></i>
                                                <strong>Cash</strong> - Bayar langsung ke kasir
                                            </label>
                                        </div>

                                        <div class="form-check mb-2">
                                            <input class="form-check-input metodeRadio" type="radio" name="metode_pembayaran"
                                                id="transfer" value="Transfer">
                                            <label class="form-check-label" for="transfer">
                                                <i class="fas fa-exchange-alt me-2 text-info"></i>
                                                <strong>Transfer Bank</strong>
                                            </label>
                                        </div>

                                        <div class="form-check">
                                            <input class="form-check-input metodeRadio" type="radio" name="metode_pembayaran"
                                                id="ewallet" value="E-Wallet">
                                            <label class="form-check-label" for="ewallet">
                                                <i class="fas fa-mobile-alt me-2 text-warning"></i>
                                                <strong>E-Wallet</strong> - QRIS / Dana / OVO / GoPay
                                            </label>
                                        </div>
                                    </div>

                                    @error('metode_pembayaran')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Upload Bukti Pembayaran -->
                                <div class="mb-3" id="uploadBuktiWrapper" style="display:none;">
                                    <label class="form-label fw-bold">Upload Bukti Pembayaran <span class="text-danger">*</span></label>

                                    <input type="file" class="form-control" name="bukti_pembayaran"
                                        id="buktiPembayaran" accept="image/*,.jpg,.jpeg,.png">

                                    <small class="text-muted">Upload bukti transfer / QRIS.</small>

                                    @error('bukti_pembayaran')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Payment Instructions -->
                                <div id="paymentInstructions" class="mt-4">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="card-title mb-0" id="instructionTitle">Instruksi Pembayaran Cash</h6>
                                        </div>
                                        <div class="card-body" id="instructionContent">
                                            <p>Bayar langsung di loket bioskop TIXKOM:</p>
                                            <ol>
                                                <li>Bawa kode pemesanan: <strong>{{ $pemesanan->kode_pemesanan }}</strong></li>
                                                <li>Tunjukan kode pemesanan ke kasir</li>
                                                <li>Bayar dengan cash sebesar <strong>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong></li>
                                                <li>Tunggu konfirmasi dari kasir</li>
                                            </ol>
                                            <div class="alert alert-warning mt-3">
                                                <small>
                                                    <i class="fas fa-clock me-1"></i>
                                                    Batas waktu pembayaran: 2 jam dari pemesanan.
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                                        <i class="fas fa-check-circle me-2"></i>Konfirmasi Pesanan - Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                                    </button>
                                    <a href="{{ route('pemesanan.riwayat') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Riwayat
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Order Summary Card -->
                    <div class="card sticky-top" style="top: 100px;">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">Ringkasan Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Kode Pemesanan:</span>
                                <strong>{{ $pemesanan->kode_pemesanan }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Harga Tiket:</span>
                                <span>Rp {{ number_format($pemesanan->jadwal->film->harga->nominal, 0, ',', '.') }} x {{ $pemesanan->kursi->count() }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between fw-bold fs-5">
                                <span>Total:</span>
                                <span class="text-success">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                            </div>
                            
                            <div class="mt-3 p-3 bg-light rounded">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Pesanan akan berstatus <strong>Menunggu</strong> sampai dikonfirmasi oleh kasir.
                                </small>
                            </div>

                            <!-- Status Info -->
                            <div class="mt-3 p-3 border rounded">
                                <h6 class="mb-2">Status Pesanan:</h6>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-warning me-2">MENUNGGU</span>
                                    <small>Menunggu konfirmasi kasir</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentForm = document.getElementById('paymentForm');
    const submitBtn = document.getElementById('submitBtn');
    const paymentMethods = document.querySelectorAll('input[name="metode_pembayaran"]');

    const instructionsDiv = document.getElementById('paymentInstructions');
    const instructionTitle = document.getElementById('instructionTitle');
    const instructionContent = document.getElementById('instructionContent');

    const uploadWrapper = document.getElementById('uploadBuktiWrapper');
    const buktiInput = document.getElementById('buktiPembayaran');

    // Data dari Laravel
    const totalHarga = {{ $pemesanan->total_harga }};
    const kodePemesanan = '{{ $pemesanan->kode_pemesanan }}';
    const formattedTotal = new Intl.NumberFormat('id-ID').format(totalHarga);

    const paymentInstructions = {
        'E-Wallet': {
            title: 'Instruksi Pembayaran E-Wallet',
            content: `
                <ol>
                    <li>Buka aplikasi e-wallet Anda</li>
                    <li>Pilih menu "Bayar" atau "Scan QR"</li>
                    <li>Scan QR code di loket kasir TIXKOM</li>
                    <li>Masukkan nominal <strong>Rp ${formattedTotal}</strong></li>
                    <li>Upload bukti pembayaran</li>
                </ol>
            `
        },
        'Transfer': {
            title: 'Instruksi Pembayaran Transfer Bank',
            content: `
                <p>Transfer ke salah satu rekening berikut:</p>
                <ul>
                    <li>BCA — 1234567890 — TIXKOM INDONESIA</li>
                    <li>Mandiri — 0987654321 — TIXKOM INDONESIA</li>
                    <li>BNI — 5678901234 — TIXKOM INDONESIA</li>
                </ul>
                <p>Nominal: <strong>Rp ${formattedTotal}</strong></p>
                <p>Kode Unik: <strong>${kodePemesanan}</strong></p>
            `
        },
        'Cash': {
            title: 'Instruksi Pembayaran Cash',
            content: `
                <p>Bawa kode pemesanan: <strong>${kodePemesanan}</strong></p>
                <p>Bayar di loket sebesar <strong>Rp ${formattedTotal}</strong></p>
            `
        }
    };

    function updatePaymentUI(method) {
        // Update instruksi
        instructionTitle.textContent = paymentInstructions[method].title;
        instructionContent.innerHTML = paymentInstructions[method].content;

        // Show/hide upload bukti
        const needUpload = (method === 'Transfer' || method === 'E-Wallet');

        uploadWrapper.style.display = needUpload ? 'block' : 'none';
        buktiInput.required = needUpload;

        if (!needUpload) {
            buktiInput.value = ""; // reset saat cash
        }
    }

    // Ambil method yang tercentang REAL
    const initialMethod = document.querySelector('input[name="metode_pembayaran"]:checked').value;
    updatePaymentUI(initialMethod);

    // Saat user ganti metode
    paymentMethods.forEach(radio => {
        radio.addEventListener('change', function() {
            updatePaymentUI(this.value);
        });
    });

    // Prevent double submit
    paymentForm.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    });
});
</script>

@endsection