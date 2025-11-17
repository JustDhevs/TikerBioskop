@extends('layouts.admin')

@section('title', 'Promo - TIXKOM')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Promo List</h1>
    <a href="{{ route('admin.promo.create') }}" class="btn btn-primary mb-3">+ Add Promo</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nama Promo</th>
                <th>Tipe</th>
                <th>Nilai</th>
                <th>Status</th>
                <th>Berlaku</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($promos as $promo)
            <tr>
                <td>{{ $promo->nama_promo }}</td>
                <td>{{ ucfirst($promo->tipe) }}</td>
                <td>{{ $promo->tipe == 'percent' ? $promo->nilai.'%' : 'Rp '.number_format($promo->nilai,0,',','.') }}</td>
                <td>{{ $promo->status ? 'Aktif' : 'Nonaktif' }}</td>
                <td>{{ $promo->berlaku_dari->format('d M Y') }} - {{ $promo->berlaku_sampai->format('d M Y') }}</td>
                <td>
                    @if($promo->gambar)
                        <img src="{{ asset('storage/' . $promo->gambar) }}" alt="{{ $promo->nama_promo }}" width="80">
                    @else
                        -
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.promo.show', $promo->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.promo.edit', $promo->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.promo.destroy', $promo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus promo ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada promo</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
