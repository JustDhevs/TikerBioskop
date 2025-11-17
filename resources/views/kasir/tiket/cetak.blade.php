<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Tiket - {{ $pemesanan->kode_pemesanan }}</title>
    <style>
        body { 
            font-family: 'Courier New', monospace; 
            margin: 0; 
            padding: 20px; 
            background: #f8f9fa; 
        }
        .ticket { 
            max-width: 400px; 
            margin: 0 auto; 
            background: white; 
            border: 2px solid #333; 
            border-radius: 10px; 
            padding: 20px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
        }
        .header { 
            text-align: center; 
            border-bottom: 2px dashed #333; 
            padding-bottom: 15px; 
            margin-bottom: 15px; 
        }
        .header h1 { 
            margin: 0; 
            color: #007bff; 
            font-size: 24px; 
        }
        .info-section { 
            margin-bottom: 15px; 
        }
        .info-row { 
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 5px; 
        }
        .label { 
            font-weight: bold; 
            min-width: 120px; 
        }
        .value { 
            text-align: right; 
        }
        .seats { 
            display: flex; 
            flex-wrap: wrap; 
            gap: 5px; 
            margin: 10px 0; 
        }
        .seat-badge { 
            background: #007bff; 
            color: white; 
            padding: 2px 8px; 
            border-radius: 4px; 
            font-size: 12px; 
        }
        .barcode { 
            text-align: center; 
            margin: 20px 0; 
            padding: 10px; 
            background: #f8f9fa; 
            border-radius: 5px; 
        }
        .footer { 
            text-align: center; 
            margin-top: 20px; 
            padding-top: 15px; 
            border-top: 2px dashed #333; 
            font-size: 12px; 
            color: #666; 
        }
        .no-print { 
            text-align: center; 
            margin-top: 20px; 
        }
        .btn { 
            padding: 10px 20px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            text-decoration: none; 
            display: inline-block; 
            margin: 0 5px; 
        }
        .btn-primary { 
            background: #007bff; 
            color: white; 
        }
        .btn-secondary { 
            background: #6c757d; 
            color: white; 
        }
        @media print {
            body { 
                background: white; 
                padding: 0; 
            }
            .ticket { 
                box-shadow: none; 
                border: 1px solid #000; 
                margin: 0; 
                max-width: none; 
            }
            .no-print { 
                display: none; 
            }
        }
    </style>
    <!-- Tambahkan font barcode -->
    <link href="https://fonts.googleapis.com/css2?family=Libre+Barcode+128&display=swap" rel="stylesheet">
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>TIXKOM CINEMA</h1>
            <p>Your Movie Experience Partner</p>
        </div>

        <div class="info-section">
            <div class="info-row">
                <span class="label">Kode Tiket:</span>
                <span class="value"><strong>{{ $pemesanan->kode_pemesanan }}</strong></span>
            </div>
            <div class="info-row">
                <span class="label">Film:</span>
                <span class="value">{{ $pemesanan->jadwal->film->judul }}</span>
            </div>
            <div class="info-row">
                <span class="label">Genre:</span>
                <span class="value">{{ $pemesanan->jadwal->film->genre }}</span>
            </div>
            <div class="info-row">
                <span class="label">Durasi:</span>
                <span class="value">{{ $pemesanan->jadwal->film->durasi }} menit</span>
            </div>
        </div>

        <div class="info-section">
            <div class="info-row">
                <span class="label">Tanggal:</span>
                <span class="value">{{ \Carbon\Carbon::parse($pemesanan->jadwal->tanggal)->format('d F Y') }}</span>
            </div>
            <div class="info-row">
                <span class="label">Jam:</span>
                <span class="value">{{ \Carbon\Carbon::parse($pemesanan->jadwal->jam)->format('H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="label">Studio:</span>
                <span class="value">{{ $pemesanan->jadwal->studio }}</span>
            </div>
        </div>

        <div class="info-section">
            <div class="info-row">
                <span class="label">Kursi:</span>
                <span class="value">
                    <div class="seats">
                        @foreach($pemesanan->kursi as $kursi)
                            <span class="seat-badge">{{ $kursi->kode_kursi }}</span>
                        @endforeach
                    </div>
                </span>
            </div>
        </div>

        <div class="info-section">
            <div class="info-row">
                <span class="label">Pelanggan:</span>
                <span class="value">{{ $pemesanan->user->name ?? 'Customer Offline' }}</span>
            </div>
        </div>

        <div class="info-section">
            <div class="info-row">
                <span class="label">Total Harga:</span>
                <span class="value"><strong>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong></span>
            </div>
            <div class="info-row">
                <span class="label">Metode Bayar:</span>
                <span class="value">{{ $pemesanan->metode_pembayaran ?? 'Cash' }}</span>
            </div>
            <div class="info-row">
                <span class="label">Status:</span>
                <span class="value">
                    <strong>
                        @if($pemesanan->status == 'paid')
                            LUNAS
                        @elseif($pemesanan->status == 'pending')
                            PENDING
                        @else
                            {{ strtoupper($pemesanan->status) }}
                        @endif
                    </strong>
                </span>
            </div>
        </div>

        <div class="barcode">
            <div style="font-family: 'Libre Barcode 128', cursive; font-size: 48px; line-height: 1;">
                {{ $pemesanan->kode_pemesanan }}
            </div>
            <small>{{ $pemesanan->kode_pemesanan }}</small>
        </div>

        <div class="footer">
            <p>** Tiket ini harus ditunjukkan di loket **</p>
            <p>Harap datang 15 menit sebelum film dimulai</p>
            <p>Terima kasih telah memilih TIXKOM</p>
            <p>Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="no-print">
        <button onclick="window.print()" class="btn btn-primary">
            🖨️ Cetak Tiket
        </button>
        <a href="{{ route('kasir.dashboard') }}" class="btn btn-secondary">
            ← Kembali ke Dashboard
        </a>
    </div>

    <script>
        // Auto print when page loads
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };

        // After print, redirect back
        window.onafterprint = function() {
            setTimeout(function() {
                window.location.href = "{{ route('kasir.dashboard') }}";
            }, 1000);
        };
    </script>
</body>
</html>