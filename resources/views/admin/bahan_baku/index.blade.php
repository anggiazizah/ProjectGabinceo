@extends('layouts.app')

@section('title', 'Bahan Baku')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Bahan Baku</h4>
        <a href="{{ route('admin.bahan-baku.create') }}" class="btn btn-primary">+ Tambah Bahan</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama bahan...">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Cari</button>
            @if (request('q'))
                <a href="{{ route('admin.bahan-baku.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
            <thead class="table-light">
                <tr>
                    <th style="width:60px">#</th>
                    <th>Nama</th>
                    <th>Supplier</th>
                    <th>Stok</th>
                    <th>Stok Minimum</th>
                    <th>Keterangan</th>
                    <th style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bahan as $b)
                    <tr>
                        <td>{{ $bahan->firstItem() + $loop->index }}</td>
                        <td>
                            {{ $b->nama }}
                            @if ($b->menipis)
                                <span class="badge bg-danger">Menipis</span>
                            @endif
                        </td>
                        <td>{{ $b->supplier->nama ?? '-' }}</td>
                        <td>{{ rtrim(rtrim(number_format($b->stok, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}</td>
                        <td>{{ rtrim(rtrim(number_format($b->stok_minimum, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}</td>
                        <td>{{ $b->keterangan ?: '-' }}</td>
                        <td>
                            <a href="{{ route('admin.bahan-baku.edit', $b) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.bahan-baku.destroy', $b) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada data bahan baku.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $bahan->links() }}
</div>
@endsection
