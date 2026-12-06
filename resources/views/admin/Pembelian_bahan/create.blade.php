@extends('layouts.app')

@section('title', 'Tambah Pembelian Bahan Baku')

@section('content')
<div class="container">
    <h4 class="mb-3">Tambah Pembelian Bahan Baku</h4>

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
            <form action="{{ route('admin.pembelian-bahan.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="supplier_id" class="form-label">Supplier <span class="text-muted">(opsional)</span></label>
                        <select id="supplier_id" name="supplier_id" class="form-select">
                            <option value="">-- Pilih Supplier --</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->nama }}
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
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input id="jumlah" type="number" step="any" name="jumlah" value="{{ old('jumlah') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="harga_satuan" class="form-label">Harga Satuan (Rp)</label>
                        <input id="harga_satuan" type="number" step="any" name="harga_satuan" value="{{ old('harga_satuan') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_pembelian" class="form-label">Tanggal Pembelian</label>
                        <input id="tanggal_pembelian" type="date" name="tanggal_pembelian"
                               value="{{ old('tanggal_pembelian', date('Y-m-d')) }}" class="form-control" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="2" class="form-control">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.pembelian-bahan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
