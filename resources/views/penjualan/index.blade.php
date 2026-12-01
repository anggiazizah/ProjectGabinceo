@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Penjualan</h4>
        <a href="{{ route('penjualan.create') }}" class="btn btn-primary">+ Tambah Penjualan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari lokasi jual...">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Cari</button>
            @if (request('q'))
                <a href="{{ route('penjualan.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:60px">No.</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Dicatat oleh</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th class="text-end">Total</th>
                    <th style="width:210px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $d)
                    <tr>
                        <td>{{ $data->firstItem() + $loop->index }}</td>
                        <td>{{ $d->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $d->lokasi_jual }}</td>
                        <td>{{ $d->user->name }}</td>
                        <td>{{ $d->metode_bayar === 'qris' ? 'QRIS' : 'Cash' }}</td>
                        <td>
                            @if ($d->status_bayar === 'lunas')
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum lunas</span>
                            @endif
                        </td>
                        <td class="text-end">Rp {{ number_format($d->total, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('penjualan.show', $d->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('penjualan.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('penjualan.destroy', $d->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus penjualan ini? Stok produk akan dikembalikan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $data->links() }}
</div>
@endsection
