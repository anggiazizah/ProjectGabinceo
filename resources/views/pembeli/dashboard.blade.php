@extends('layouts.app')

@section('title', 'Dashboard Pembeli')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Halo, {{ auth()->user()->name }}</h4>
        <a href="{{ route('pembeli.preorder.create') }}" class="btn btn-primary">+ Buat Pre-Order</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach (\App\Models\Preorder::STATUS as $kode => [$label])
            <div class="col-6 col-md-3">
                <div class="card gb-stat h-100">
                    <div class="card-body py-3">
                        <div class="small text-muted">{{ $label }}</div>
                        <div class="fs-2 gb-display">{{ $hitung[$kode] ?? 0 }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between">
            <strong>Pesanan terakhir</strong>
            <a href="{{ route('pembeli.preorder.index') }}" class="small">Lihat semua</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <tbody>
                    @forelse ($terakhir as $po)
                        <tr>
                            <td><a href="{{ route('pembeli.preorder.show', $po) }}">{{ $po->kode }}</a></td>
                            <td>Antar {{ $po->tanggal_antar->format('d/m/Y') }} {{ $po->jam }}</td>
                            <td>Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                            <td><span class="badge bg-{{ $po->badge_status }}">{{ $po->label_status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted py-4">
                                Belum ada pesanan. <a href="{{ route('pembeli.preorder.create') }}">Buat pre-order pertamamu.</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
