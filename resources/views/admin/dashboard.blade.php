@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container">
    <h4 class="mb-3">Dashboard Admin</h4>

    <div class="row g-3 mb-4">
        @php
            $kartu = [
                ['Pre-order menunggu', $stat['po_diajukan'], route('admin.preorder.index', ['status' => 'diajukan'])],
                ['Bukti bayar perlu dicek', $stat['bayar_menunggu'], route('admin.preorder.index', ['bayar' => 'menunggu_verifikasi'])],
                ['Siap diantar', $stat['siap_antar'], route('admin.preorder.index', ['status' => 'disetujui'])],
                ['Varian produk', $stat['produk'], route('admin.produk.index')],
                ['Jenis bahan baku', $stat['bahan'], route('admin.bahan-baku.index')],
            ];
        @endphp
        @foreach ($kartu as [$label, $nilai, $url])
            <div class="col-6 col-lg">
                <a href="{{ $url }}" class="text-decoration-none">
                    <div class="card gb-stat h-100">
                        <div class="card-body py-3">
                            <div class="small text-muted">{{ $label }}</div>
                            <div class="fs-2 gb-display text-dark">{{ $nilai }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between">
                    <strong>Pre-order terbaru</strong>
                    <a href="{{ route('admin.preorder.index') }}" class="small">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <tbody>
                            @forelse ($preorderBaru as $po)
                                <tr>
                                    <td><a href="{{ route('admin.preorder.show', $po) }}">{{ $po->kode }}</a></td>
                                    <td>{{ $po->user->name }}</td>
                                    <td>Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                                    <td><span class="badge bg-{{ $po->badge_status }}">{{ $po->label_status }}</span></td>
                                </tr>
                            @empty
                                <tr><td class="text-center text-muted py-3">Belum ada pre-order.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header bg-white"><strong>Stok produk menipis</strong></div>
                <ul class="list-group list-group-flush">
                    @forelse ($produkMenipis as $p)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $p->nama }} <span class="badge bg-warning text-dark">{{ $p->stok }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Semua stok aman.</li>
                    @endforelse
                </ul>
            </div>
            <div class="card">
                <div class="card-header bg-white"><strong>Bahan baku di bawah minimum</strong></div>
                <ul class="list-group list-group-flush">
                    @forelse ($bahanMenipis as $b)
                        <li class="list-group-item d-flex justify-content-between">
                            {{ $b->nama }}
                            <span class="badge bg-danger">{{ rtrim(rtrim(number_format($b->stok, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Semua bahan aman.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
