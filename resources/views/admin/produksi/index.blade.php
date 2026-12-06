@extends('layouts.app')

@section('title', 'Data Produksi')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Produksi</h4>
        <a href="{{ route('admin.produksi.create') }}" class="btn btn-primary">+ Tambah Produksi</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width:60px">No</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Bahan Baku Digunakan</th>
                    <th>Jumlah Bahan</th>
                    <th>Hasil Produk</th>
                    <th>Catatan</th>
                    <th style="width:100px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produksis as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->tanggal_produksi }}</td>
                        <td>{{ $item->produk->nama ?? '-' }}</td>
                        <td>{{ $item->bahanBaku->nama ?? '-' }}</td>
                        <td>{{ $item->jumlah_bahan_digunakan }} {{ $item->bahanBaku->satuan ?? '' }}</td>
                        <td>{{ $item->jumlah_hasil_produk }}</td>
                        <td>{{ $item->catatan ?? '-' }}</td>
                        <td>
                            <form action="{{ route('admin.produksi.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Hapus data produksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data produksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
