@extends('layouts.app')

@section('content')
<div class="container" style="max-width:900px">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Detail Penjualan #{{ $penjualan->id }}</h4>
        <div>
            @unless ($penjualan->preorder_id)
                <a href="{{ route('penjualan.edit', $penjualan->id) }}" class="btn btn-warning btn-sm">Edit</a>
            @endunless
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
    </div>


    <div class="card mb-4">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Tanggal</dt>
                <dd class="col-sm-8">{{ $penjualan->tanggal->format('d-m-Y') }}</dd>

                <dt class="col-sm-4">Lokasi Jual</dt>
                <dd class="col-sm-8">{{ $penjualan->lokasi_jual }}</dd>

                @if ($penjualan->pembeli)
                    <dt class="col-sm-4">Pembeli</dt>
                    <dd class="col-sm-8">{{ $penjualan->pembeli->name }}</dd>

                    @if ($penjualan->preorder)
                        <dt class="col-sm-4">Sumber</dt>
                        <dd class="col-sm-8">
                            Pre-order
                            <a href="{{ route('admin.preorder.show', $penjualan->preorder_id) }}">{{ $penjualan->preorder->kode }}</a>
                        </dd>
                    @endif
                @else
                    <dt class="col-sm-4">Dicatat oleh</dt>
                    <dd class="col-sm-8">{{ $penjualan->user->name }}</dd>
                @endif

                <dt class="col-sm-4">Metode Pembayaran</dt>
                <dd class="col-sm-8">{{ $penjualan->label_metode }}</dd>

                <dt class="col-sm-4">Status</dt>
                <dd class="col-sm-8">
                    @if ($penjualan->status_bayar === 'lunas')
                        <span class="badge bg-success">Lunas</span>
                    @else
                        <span class="badge bg-warning text-dark">Belum lunas</span>
                    @endif
                </dd>
            </dl>
        </div>
    </div>

    <h5>Produk yang Dijual</h5>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:60px">#</th>
                    <th>Produk</th>
                    <th class="text-end">Jumlah</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penjualan->details as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->produk->nama }}</td>
                        <td class="text-end">{{ $d->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total</td>
                    <td class="text-end fw-bold">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
