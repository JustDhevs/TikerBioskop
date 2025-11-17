@extends('layouts.admin')

@section('title', 'Detail Promo - TIXKOM')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Detail Promo</h1>
    <a href="{{ route('admin.promo.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <div class="card">
        <div class="card-body">
            <h3>{{ $promo->nama_promo }}</h3>
            <p>{{ $promo->deskripsi }}</p>
            <p>Tipe: <strong>{{ ucfirst($promo->tipe) }}</strong></p>
            <p>Nilai: <strong>{{ $promo->tipe=='percent' ? $promo->nilai.'%' : 'Rp '.number_format($promo->nilai,0,',','.') }}</strong></p>
            <p>Status: <strong>{{ $promo->status ? 'Aktif' : 'Nonaktif' }}</strong></p>
            <p>Berlaku: <strong>{{ $promo->berlaku_dari->format('d M Y') }} - {{ $promo->berlaku_sampai->format('d M Y') }}</strong></p>
            @if($promo->gambar)
                <img src="{{ asset('storage/' . $promo->gambar) }}" width="250" class="mt-3">
            @endif
        </div>
    </div>
</div>
@endsection
