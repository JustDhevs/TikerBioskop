@extends('layouts.admin')

@section('title', 'Tambah Promo - TIXKOM')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Tambah Promo</h1>
    <a href="{{ route('admin.promo.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('admin.promo.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Promo</label>
            <input type="text" name="nama_promo" class="form-control" value="{{ old('nama_promo') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" class="form-control" required>
                <option value="percent" {{ old('tipe')=='percent'?'selected':'' }}>Percent (%)</option>
                <option value="fixed" {{ old('tipe')=='fixed'?'selected':'' }}>Fixed (Rp)</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai</label>
            <input type="number" name="nilai" class="form-control" value="{{ old('nilai') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="1" {{ old('status')=='1'?'selected':'' }}>Aktif</option>
                <option value="0" {{ old('status')=='0'?'selected':'' }}>Nonaktif</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Berlaku Dari</label>
            <input type="date" name="berlaku_dari" class="form-control" value="{{ old('berlaku_dari') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Berlaku Sampai</label>
            <input type="date" name="berlaku_sampai" class="form-control" value="{{ old('berlaku_sampai') }}" required>
        </div>

        <button class="btn btn-primary">Simpan Promo</button>
    </form>
</div>
@endsection
