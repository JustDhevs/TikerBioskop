@extends('layouts.app')

@section('title', 'Pilih Kursi - ' . $jadwal->film->judul)

@section('content')
<div class="container py-4 pilih-kursi-page">
    <div class="row">
        <div class="col-12">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('film.detail', $jadwal->film->id) }}" class="text-decoration-none">{{ $jadwal->film->judul }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('pemesanan.jadwal', $jadwal->film->id) }}" class="text-decoration-none">Pilih Jadwal</a></li>
                    <li class="breadcrumb-item active">Pilih Kursi</li>
                </ol>
            </nav>

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-chair me-2"></i>Pilih Kursi
                        </h3>
                        <div class="text-end">
                            <h5 class="mb-0">{{ $jadwal->film->judul }}</h5>
                            <small class="opacity-75">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }} • 
                                {{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4">
                    <div class="row">
                        <!-- Left Column - Seat Selection -->
                        <div class="col-lg-8">
                            <!-- Film Info Card -->
                            <div class="card border-0 bg-light mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 text-center mb-3 mb-md-0">
                                            <img src="{{ $jadwal->film->poster ? asset('storage/' . $jadwal->film->poster) : 'https://via.placeholder.com/80x120/2D3748/FFFFFF?text=No+Poster' }}" 
                                                 alt="{{ $jadwal->film->judul }}" 
                                                 class="rounded shadow-sm"
                                                 style="width: 80px; height: 120px; object-fit: cover;">
                                        </div>
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <small class="text-muted d-block">Film</small>
                                                    <strong>{{ $jadwal->film->judul }}</strong>
                                                </div>
                                                <div class="col-sm-3">
                                                    <small class="text-muted d-block">Tanggal</small>
                                                    <strong>{{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d M Y') }}</strong>
                                                </div>
                                                <div class="col-sm-3">
                                                    <small class="text-muted d-block">Jam</small>
                                                    <strong>{{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}</strong>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col-12">
                                                    <small class="text-muted d-block">Studio</small>
                                                    <strong>{{ $jadwal->studio->nama_studio ?? $jadwal->studio }}</strong>
                                                    <span class="badge bg-primary ms-2">{{ $jadwal->studio->tipe ?? 'Regular' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Seat Selection Area -->
                            <div class="seat-selection-area">
                                <div class="text-center mb-4">
                                    <!-- Screen -->
                                    <div class="screen-display mb-4">
                                        <div class="screen bg-gradient py-3 text-white rounded shadow">
                                            <i class="fas fa-film me-2"></i>LAYAR BIOSKOP
                                        </div>
                                        <div class="screen-reflection mt-2"></div>
                                    </div>

                                    <!-- Seat Layout -->
                                    <form id="seatForm" action="{{ route('pemesanan.proses') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
                                        
                                        <div class="seat-layout-container">
                                            @php
                                                $rows = ['A', 'B', 'C', 'D', 'E'];
                                                $seatsPerRow = 10;
                                            @endphp
                                            
                                            @foreach($rows as $row)
                                                <div class="seat-row mb-3">
                                                    <div class="row-label fw-bold text-primary mb-2 text-center">
                                                        Baris {{ $row }}
                                                    </div>
                                                    <div class="seat-row">
                                                        @for($i = 1; $i <= $seatsPerRow; $i++)
                                                            @php
                                                                $kodeKursi = $row . $i;
                                                                $kursiItem = $kursi->firstWhere('kode_kursi', $kodeKursi);
                                                                $isAvailable = $kursiItem && $kursiItem->status == 'Tersedia';
                                                                $seatId = "seat-{$kodeKursi}";
                                                            @endphp
                                                            <div class="seat-item">
                                                                <input type="checkbox" 
                                                                       name="kursi_id[]" 
                                                                       value="{{ $kursiItem->id ?? '' }}" 
                                                                       id="{{ $seatId }}"
                                                                       class="seat-checkbox d-none"
                                                                       {{ !$isAvailable ? 'disabled' : '' }}>
                                                                <label for="{{ $seatId }}" 
                                                                       class="seat {{ $isAvailable ? 'available' : 'occupied' }}"
                                                                       data-seat="{{ $kodeKursi }}"
                                                                       title="{{ $isAvailable ? 'Kursi ' . $kodeKursi . ' - Tersedia' : 'Kursi ' . $kodeKursi . ' - Terisi' }}">
                                                                    {{ $i }}
                                                                </label>
                                                            </div>
                                                        @endfor
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column - Order Summary -->
                        <div class="col-lg-4">
                            <div class="sticky-top" style="top: 100px;">
                                <!-- Order Summary -->
                                <div class="card border-0 shadow-sm mb-4">
                                    <div class="card-header bg-success text-white py-3">
                                        <h5 class="card-title mb-0">
                                            <i class="fas fa-receipt me-2"></i>Ringkasan Pesanan
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="orderSummary" class="text-center py-3">
                                            <i class="fas fa-chair fa-2x text-muted mb-2"></i>
                                            <p class="text-muted mb-0">Pilih kursi terlebih dahulu</p>
                                        </div>
                                        
                                        <div class="order-details mt-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="text-muted">Harga per kursi:</span>
                                                <span class="fw-bold">Rp {{ number_format($jadwal->film->harga->nominal, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="text-muted">Jumlah kursi:</span>
                                                <span id="seatCount" class="fw-bold">0</span>
                                            </div>
                                            <hr>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold fs-5">Total:</span>
                                                <span id="totalHarga" class="fw-bold fs-5 text-success">Rp 0</span>
                                            </div>
                                        </div>
                                        
                                        <button type="submit" form="seatForm" class="btn btn-success btn-lg w-100 mt-4 py-3" disabled id="continueBtn">
                                            <i class="fas fa-credit-card me-2"></i>Lanjutkan Pembayaran
                                        </button>
                                    </div>
                                </div>

                                <!-- Seat Legend -->
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-light py-3">
                                        <h6 class="card-title mb-0">
                                            <i class="fas fa-info-circle me-2"></i>Keterangan Kursi
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="legend-item d-flex align-items-center mb-3">
                                            <div class="seat available legend-seat me-3"></div>
                                            <div>
                                                <small class="fw-bold d-block">Tersedia</small>
                                                <small class="text-muted">Kursi dapat dipilih</small>
                                            </div>
                                        </div>
                                        <div class="legend-item d-flex align-items-center mb-3">
                                            <div class="seat occupied legend-seat me-3"></div>
                                            <div>
                                                <small class="fw-bold d-block">Terisi</small>
                                                <small class="text-muted">Kursi sudah dipesan</small>
                                            </div>
                                        </div>
                                        <div class="legend-item d-flex align-items-center">
                                            <div class="seat selected legend-seat me-3"></div>
                                            <div>
                                                <small class="fw-bold d-block">Dipilih</small>
                                                <small class="text-muted">Kursi yang Anda pilih</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Seat Styles */
.seat {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    position: relative;
}

.seat.available {
    background: #28a745;
    color: white;
    border-color: #28a745;
}

.seat.available:hover {
    background: #218838;
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
}

.seat.occupied {
    background: #dc3545;
    color: white;
    cursor: not-allowed;
    opacity: 0.6;
}

.seat.selected {
    background: #007bff;
    color: white;
    border-color: #0056b3;
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
    animation: pulse 2s infinite;
}

/* Legend Seat */
.legend-seat {
    width: 30px;
    height: 30px;
    font-size: 0.8rem;
}

/* Screen Styles */
.screen {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    font-weight: bold;
    letter-spacing: 3px;
    position: relative;
}

.screen-display {
    position: relative;
}

.screen-reflection {
    width: 80%;
    height: 8px;
    background: linear-gradient(135deg, transparent 0%, rgba(102, 126, 234, 0.3) 50%, transparent 100%);
    margin: 0 auto;
    border-radius: 50%;
    filter: blur(2px);
}

/* Seat Layout */
.seat-layout-container {
    max-width: 650px;
    margin: 0 auto;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 15px;
    border: 1px solid #e9ecef;
}

/* Gunakan Grid supaya kursi rata dan tidak turun */
.seat-row {
    display: grid;
    grid-template-columns: repeat(10, 1fr); /* 10 kursi per baris */
    gap: 8px;
    justify-items: center;
    align-items: center;
    margin-bottom: 25px;
}

.row-label {
    font-size: 0.9rem;
    margin-bottom: 10px;
    text-align: center;
    font-weight: 600;
    color: #007bff;
}

.seat-item {
    margin: 0; /* hapus margin manual agar grid rapi */
}

/* Order Summary */
.order-details {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

/* Responsive */
@media (max-width: 768px) {
    .seat {
        width: 35px;
        height: 35px;
        font-size: 0.8rem;
    }

    .seat-layout-container {
        padding: 10px;
    }

    .legend-seat {
        width: 25px;
        height: 25px;
    }

    /* di HP, biar grid tetap rapi tapi bisa wrap */
    .seat-row {
        grid-template-columns: repeat(5, 1fr);
    }
}

/* Animation */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}
</style>


<script>
// GANTI SEMUA script di pilih-kursi.blade.php dengan ini:
document.addEventListener('DOMContentLoaded', function() {
    const seatCheckboxes = document.querySelectorAll('.seat-checkbox');
    const continueBtn = document.getElementById('continueBtn');
    const orderSummary = document.getElementById('orderSummary');
    const totalHarga = document.getElementById('totalHarga');
    const seatCount = document.getElementById('seatCount');
    const hargaPerKursi = {{ $jadwal->film->harga->nominal }};
    let selectedSeats = [];

    // Load Midtrans script
    const script = document.createElement('script');
    script.src = 'https://app.sandbox.midtrans.com/snap/snap.js';
    script.setAttribute('data-client-key', '{{ env('MIDTRANS_CLIENT_KEY') }}');
    document.head.appendChild(script);

    // Event listener untuk kursi
    seatCheckboxes.forEach(checkbox => {
        if (!checkbox.disabled) {
            checkbox.addEventListener('change', updateOrderSummary);
        }
    });

    function updateOrderSummary() {
        selectedSeats = [];
        let total = 0;

        seatCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                const seatLabel = document.querySelector(`label[for="${checkbox.id}"]`);
                const seatNumber = seatLabel.getAttribute('data-seat');
                selectedSeats.push(seatNumber);
                total += hargaPerKursi;
            }
        });

        // Update UI
        if (selectedSeats.length > 0) {
            orderSummary.innerHTML = `
                <div class="selected-seats">
                    <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                    <h6 class="fw-bold mb-2">Kursi Dipilih:</h6>
                    <p class="fw-bold text-primary mb-1">${selectedSeats.join(', ')}</p>
                    <small class="text-muted">${selectedSeats.length} kursi terpilih</small>
                </div>
            `;
            seatCount.textContent = selectedSeats.length;
            totalHarga.textContent = `Rp ${total.toLocaleString('id-ID')}`;
            continueBtn.disabled = false;
            continueBtn.classList.remove('btn-secondary');
            continueBtn.classList.add('btn-success');
        } else {
            orderSummary.innerHTML = `
                <i class="fas fa-chair fa-2x text-muted mb-2"></i>
                <p class="text-muted mb-0">Pilih kursi terlebih dahulu</p>
            `;
            seatCount.textContent = '0';
            totalHarga.textContent = 'Rp 0';
            continueBtn.disabled = true;
            continueBtn.classList.remove('btn-success');
            continueBtn.classList.add('btn-secondary');
        }

        // Update seat visual states
        document.querySelectorAll('.seat').forEach(seat => {
            const checkbox = document.getElementById(seat.htmlFor);
            if (checkbox) {
                if (checkbox.checked) {
                    seat.classList.add('selected');
                    seat.classList.remove('available');
                } else if (!checkbox.disabled) {
                    seat.classList.remove('selected');
                    seat.classList.add('available');
                }
            }
        });
    }

    // LANGSUNG MIDTRANS KALO KLIK CONTINUE!
    continueBtn.addEventListener('click', async function(e) {
        e.preventDefault();
        
        if (selectedSeats.length === 0) {
            alert('Pilih kursi dulu bang!');
            return;
        }

        continueBtn.disabled = true;
        continueBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Nunggu Midtrans...';

        try {
            // 1. Submit form buat bikin pemesanan
            const formData = new FormData(document.getElementById('seatForm'));
            
            const response = await fetch("{{ route('pemesanan.proses') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();
            
            if (data.success) {
                // 2. Dapetin snap token dari Midtrans
                const tokenResponse = await fetch(`/payment/generate-token/${data.pemesanan_id}`);
                const tokenData = await tokenResponse.json();
                
                if (tokenData.success && tokenData.snap_token) {
                    // 3. BUKA POPUP MIDTRANS!
                    window.snap.pay(tokenData.snap_token, {
                        onSuccess: function(result) {
                            console.log('Payment success:', result);
                            window.location.href = '/payment/finish?order_id=' + result.order_id;
                        },
                        onPending: function(result) {
                            console.log('Payment pending:', result);
                            window.location.href = '/payment/pending?order_id=' + result.order_id;
                        },
                        onError: function(result) {
                            console.log('Payment error:', result);
                            window.location.href = '/payment/error?order_id=' + result.order_id;
                        },
                        onClose: function() {
                            console.log('Popup ditutup');
                            continueBtn.disabled = false;
                            continueBtn.innerHTML = '<i class="fas fa-credit-card me-2"></i>Lanjutkan Pembayaran';
                        }
                    });
                } else {
                    throw new Error('Gagal dapetin token pembayaran');
                }
            } else {
                throw new Error(data.message || 'Gagal bikin pemesanan');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error: ' + error.message);
            continueBtn.disabled = false;
            continueBtn.innerHTML = '<i class="fas fa-credit-card me-2"></i>Lanjutkan Pembayaran';
        }
    });

    // Initialize
    updateOrderSummary();
});
</script>
@endsection