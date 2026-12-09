@extends('layouts.app')

@section('content')
<div class="container" style="max-width:700px">
    <h4 class="mb-3">Edit Penjualan #{{ $p->id }}</h4>

    <div class="alert alert-info">
        Yang bisa diubah hanya data nota (tanggal, lokasi, metode, status). Produk dan jumlah tidak bisa diubah agar stok tetap benar.
    </div>

    <form method="POST" action="{{ route('penjualan.update', $p->id) }}">
        @csrf
        @method('PUT')
        @include('admin.penjualan._form')
        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('penjualan.show', $p->id) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
