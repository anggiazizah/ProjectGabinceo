@extends('layouts.app')

@section('title', 'Pre-Order')

@section('content')
<div class="container">
    <h4 class="mb-3">Pre-Order Masuk</h4>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode atau nama pembeli...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Models\Preorder::STATUS as $k => [$label])
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="bayar" class="form-select">
                <option value="">Semua pembayaran</option>
                @foreach (\App\Models\Preorder::STATUS_BAYAR as $k => [$label])
                    <option value="{{ $k }}" @selected(request('bayar') === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Filter</button>
            @if (request()->hasAny(['q', 'status', 'bayar']))
                <a href="{{ route('admin.preorder.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th>Kode</th><th>Pembeli</th><th>Jadwal antar</th><th>Total</th>
                    <th>Status</th><th>Bayar</th><th style="width:90px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($preorder as $po)
                    <tr>
                        <td>{{ $po->kode }}</td>
                        <td>{{ $po->user->name }}</td>
                        <td>{{ $po->tanggal_antar->format('d/m/Y') }} {{ $po->jam }}</td>
                        <td>Rp {{ number_format($po->total, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $po->badge_status }}">{{ $po->label_status }}</span></td>
                        <td><span class="badge bg-{{ $po->badge_bayar }}">{{ $po->label_bayar }}</span></td>
                        <td><a href="{{ route('admin.preorder.show', $po) }}" class="btn btn-sm btn-primary">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada pre-order.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $preorder->links() }}
</div>
@endsection
