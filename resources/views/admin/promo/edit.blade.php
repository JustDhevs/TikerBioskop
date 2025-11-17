@extends('layouts.admin')

@section('title', 'Edit Promo - TIXKOM')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Edit Promo</h1>
    <a href="{{ route('admin.promo.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.promo.update', $promo->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Promo</label>
            <input type="text" name="nama_promo" class="form-control" value="{{ old('nama_promo', $promo->nama_promo) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $promo->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" class="form-control" required>
                <option value="percent" {{ old('tipe', $promo->tipe)=='percent'?'selected':'' }}>Percent (%)</option>
                <option value="fixed" {{ old('tipe', $promo->tipe)=='fixed'?'selected':'' }}>Fixed (Rp)</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai</label>
            <input type="number" name="nilai" class="form-control" value="{{ old('nilai', $promo->nilai) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" name="gambar" class="form-control">
            @if($promo->gambar)
                <img src="{{ asset('storage/' . $promo->gambar) }}" width="120" class="mt-2">
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="1" {{ old('status', $promo->status)=='1'?'selected':'' }}>Aktif</option>
                <option value="0" {{ old('status', $promo->status)=='0'?'selected':'' }}>Nonaktif</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Berlaku Dari</label>
            <input type="date" name="berlaku_dari" class="form-control" value="{{ old('berlaku_dari', $promo->berlaku_dari->format('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Berlaku Sampai</label>
            <input type="date" name="berlaku_sampai" class="form-control" value="{{ old('berlaku_sampai', $promo->berlaku_sampai->format('Y-m-d')) }}" required>
        </div>

        <button class="btn btn-primary">Update Promo</button>
    </form>
</div>
@endsection
