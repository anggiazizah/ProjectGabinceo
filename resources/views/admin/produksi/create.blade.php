@extends('layouts.app')

@section('title', 'Tambah Produksi')

@section('content')
<div class="container">
    <h4 class="mb-3">Tambah Produksi</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('admin.produksi.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="produk_id" class="form-label">Produk</label>
                        <select id="produk_id" name="produk_id" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($produks as $produk)
                                <option value="{{ $produk->id }}" {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                                    {{ $produk->nama }} (Stok: {{ $produk->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="bahan_baku_id" class="form-label">Bahan Baku</label>
                        <select id="bahan_baku_id" name="bahan_baku_id" class="form-select" required>
                            <option value="">-- Pilih Bahan Baku --</option>
                            @foreach ($bahanBakus as $bahan)
                                <option value="{{ $bahan->id }}" {{ old('bahan_baku_id') == $bahan->id ? 'selected' : '' }}>
                                    {{ $bahan->nama }} (Stok: {{ $bahan->stok }} {{ $bahan->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="jumlah_bahan_digunakan" class="form-label">Jumlah Bahan Digunakan</label>
                        <input id="jumlah_bahan_digunakan" type="number" step="any" name="jumlah_bahan_digunakan"
                               value="{{ old('jumlah_bahan_digunakan') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="jumlah_hasil_produk" class="form-label">Jumlah Hasil Produk</label>
                        <input id="jumlah_hasil_produk" type="number" name="jumlah_hasil_produk"
                               value="{{ old('jumlah_hasil_produk') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_produksi" class="form-label">Tanggal Produksi</label>
                        <input id="tanggal_produksi" type="date" name="tanggal_produksi"
                               value="{{ old('tanggal_produksi', date('Y-m-d')) }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="2" class="form-control">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.produksi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
