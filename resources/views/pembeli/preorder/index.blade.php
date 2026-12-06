@extends('layouts.app')

@section('title', 'Pre-Order Saya')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Pre-Order Saya</h4>
        <a href="{{ route('pembeli.preorder.create') }}" class="btn btn-primary">+ Buat Pre-Order</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
            <thead class="table-light">
                <tr><th>Kode</th><th>Dipesan</th><th>Jadwal antar</th><th>Total</th><th>Status</th><th>Bayar</th><th style="width:90px">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($preorder as $po)
                    <tr>
                        <td>{{ $po->kode }}</td>
                        <td>{{ $po->tanggal_pesan->format('d/m/Y') }}</td>
                        <td>{{ $po->tanggal_antar->format('d/m/Y') }} {{ $po->jam }}</td>
                        <td>Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $po->badge_status }}">{{ $po->label_status }}</span></td>
                        <td><span class="badge bg-{{ $po->badge_bayar }}">{{ $po->label_bayar }}</span></td>
                        <td><a href="{{ route('pembeli.preorder.show', $po) }}" class="btn btn-sm btn-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $preorder->links() }}
</div>
@endsection
