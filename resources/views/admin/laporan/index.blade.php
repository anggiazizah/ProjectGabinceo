@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="container">
    <h4 class="mb-3">Laporan Pembelian, Produksi &amp; Stok</h4>

    {{-- Filter periode --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label for="tanggal_mulai" class="form-label mb-1">Tanggal Mulai</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="tanggal_selesai" class="form-label mb-1">Tanggal Selesai</label>
                    <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.laporan.index') }}" class="btn btn-link">Reset</a>
                </div>
                <div class="col-md-auto ms-md-auto d-flex gap-2">
                    <a href="{{ route('admin.laporan.export.pdf', request()->only('tanggal_mulai', 'tanggal_selesai')) }}"
                       class="btn btn-outline-primary">
                        <i class="fas fa-file-pdf me-1"></i> Download PDF
                    </a>
                    <a href="{{ route('admin.laporan.export.excel', request()->only('tanggal_mulai', 'tanggal_selesai')) }}"
                       class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i> Download Excel
                    </a>
                </div>
            </form>
            @if ($errors->any())
                <div class="text-danger small mt-2">{{ $errors->first() }}</div>
            @endif
            <div class="text-muted small mt-2">File yang diunduh mengikuti filter periode di atas.</div>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card gb-stat h-100">
                <div class="card-body py-3">
                    <div class="small text-muted">Total Pengeluaran Pembelian</div>
                    <div class="fs-3 gb-display text-dark">Rp {{ number_format($totalPengeluaranPembelian, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card gb-stat h-100">
                <div class="card-body py-3">
                    <div class="small text-muted">Total Hasil Produksi</div>
                    <div class="fs-3 gb-display text-dark">{{ $totalHasilProduksi }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- 1. Pembelian --}}
    <div class="card mb-4">
        <div class="card-header bg-white"><strong>1. Laporan Pembelian Bahan</strong></div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th><th>Tanggal</th><th>Supplier</th><th>Bahan Baku</th>
                        <th>Jumlah</th><th>Harga Satuan</th><th>Total Harga</th><th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporanPembelian as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->tanggal_pembelian }}</td>
                            <td>{{ $item->nama_supplier ?? '-' }}</td>
                            <td>{{ $item->nama_bahan }}</td>
                            <td>{{ $item->jumlah }} {{ $item->satuan }}</td>
                            <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $item->keterangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">Belum ada data pembelian bahan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 2. Produksi --}}
    <div class="card mb-4">
        <div class="card-header bg-white"><strong>2. Laporan Produksi</strong></div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th><th>Tanggal</th><th>Produk</th><th>Bahan Baku</th>
                        <th>Bahan Digunakan</th><th>Hasil Produk</th><th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporanProduksi as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->tanggal_produksi }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->nama_bahan }}</td>
                            <td>{{ $item->jumlah_bahan_digunakan }} {{ $item->satuan }}</td>
                            <td>{{ $item->jumlah_hasil_produk }}</td>
                            <td>{{ $item->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data produksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 3 dan 4. Stok --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white"><strong>3. Stok Bahan Baku Saat Ini</strong></div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr><th>No</th><th>Nama Bahan</th><th>Stok</th><th>Stok Minimum</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($stokBahanBaku as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->stok }} {{ $item->satuan }}</td>
                                    <td>{{ $item->stok_minimum }} {{ $item->satuan }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data bahan baku.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white"><strong>4. Stok Produk Saat Ini</strong></div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr><th>No</th><th>Nama Produk</th><th>Harga</th><th>Stok</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($stokProduk as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>{{ $item->stok }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data produk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- 5. Penjualan per varian per bulan --}}
    <div class="card mb-4">
        <div class="card-header bg-white"><strong>5. Penjualan per Varian per Bulan</strong></div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr><th>No</th><th>Bulan</th><th>Varian Produk</th><th>Jumlah Terjual</th><th>Total Pendapatan</th></tr>
                </thead>
                <tbody>
                    @forelse ($penjualanPerBulan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->bulan }}</td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->total_terjual }}</td>
                            <td>Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data penjualan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 6. Pemasukan vs pengeluaran --}}
    <div class="card mb-4">
        <div class="card-header bg-white"><strong>6. Pemasukan vs Pengeluaran</strong></div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Total Pemasukan</th><th>Total Pengeluaran</th><th>Selisih</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                        <td class="fw-semibold {{ $selisihPemasukanPengeluaran < 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($selisihPemasukanPengeluaran, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
