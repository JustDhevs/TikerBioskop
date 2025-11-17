@extends('layouts.admin')

@section('title', 'Tambah Harga - TIXKOM')

@section('content')
<div class="container-fluid py-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Harga</h1>
        <a href="{{ route('admin.harga.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Harga</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.harga.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_type" class="form-label">Tipe Harga <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('nama_type') is-invalid @enderror" 
                                   id="nama_type" 
                                   name="nama_type" 
                                   value="{{ old('nama_type') }}" 
                                   placeholder="Contoh: Regular, VIP, VVIP"
                                   required>
                            @error('nama_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nominal" class="form-label">Nominal Harga <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" 
                                       class="form-control @error('nominal') is-invalid @enderror" 
                                       id="nominal" 
                                       name="nominal" 
                                       value="{{ old('nominal') }}" 
                                       min="0"
                                       step="1000000"
                                       placeholder="Contoh: 35000"
                                       required>
                                @error('nominal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Harga dalam Rupiah (tanpa titik atau koma)</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Harga
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
                </div>
                <div class="card-body">
                    <p><strong>Contoh Tipe Harga:</strong></p>
                    <ul class="list-unstyled">
                        <li>• Regular - Rp 35.000</li>
                        <li>• VIP - Rp 50.000</li>
                        <li>• VVIP - Rp 75.000</li>
                        <li>• Executive - Rp 100.000</li>
                    </ul>
                    <hr>
                    <p class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>
                        Harga yang sudah digunakan oleh film tidak bisa dihapus.
                    </p>
                    <p class="text-muted small">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Perubahan harga akan mempengaruhi film yang menggunakan tipe harga ini.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nominalInput = document.getElementById('nominal');
    
    nominalInput.addEventListener('input', function() {
        // Format input dengan separator
        const value = this.value.replace(/\D/g, '');
        if (value) {
            this.value = parseInt(value).toLocaleString('id-ID');
        }
    });

    // Untuk form submission, kita perlu menghapus format
    const form = document.querySelector('form');
    form.addEventListener('submit', function() {
        const value = nominalInput.value.replace(/\D/g, '');
        nominalInput.value = value;
    });
});
</script>
@endsection