<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pembelian, Produksi, Penjualan &amp; Stok</title>
</head>
<body>
    <h1>Laporan Pembelian, Produksi &amp; Stok</h1>

    <p>
        <a href="{{ url('/admin/pembelian-bahan') }}">Ke Pembelian Bahan</a>
        <a href="{{ url('/admin/produksi') }}">Ke Produksi</a>
    </p>

    <form method="GET" action="{{ url('/admin/laporan') }}">
        <label for="tanggal_mulai">Tanggal Mulai:</label>
        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $tanggalMulai }}">

        <label for="tanggal_selesai">Tanggal Selesai:</label>
        <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ $tanggalSelesai }}">

        <button type="submit">Filter</button>
        <a href="{{ url('/admin/laporan') }}">Reset</a>
    </form>

    <p>
        <strong>Total Pengeluaran Pembelian:</strong> Rp {{ number_format($totalPengeluaranPembelian, 0, ',', '.') }} |
        <strong>Total Hasil Produksi:</strong> {{ $totalHasilProduksi }}
    </p>

    <hr>

    <h2>1. Laporan Pembelian Bahan</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th>Bahan Baku</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total Harga</th>
                <th>Keterangan</th>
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
                <tr>
                    <td colspan="8">Belum ada data pembelian bahan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Laporan Produksi</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Bahan Baku</th>
                <th>Bahan Digunakan</th>
                <th>Hasil Produk</th>
                <th>Catatan</th>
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
                <tr>
                    <td colspan="7">Belum ada data produksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>3. Stok Bahan Baku Saat Ini</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Bahan</th>
                <th>Stok</th>
                <th>Stok Minimum</th>
            </tr>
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
                <tr>
                    <td colspan="4">Belum ada data bahan baku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>4. Stok Produk Saat Ini</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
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
                <tr>
                    <td colspan="4">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>5. Penjualan per Varian per Bulan</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Bulan</th>
                <th>Varian Produk</th>
                <th>Jumlah Terjual</th>
                <th>Total Pendapatan</th>
            </tr>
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
                <tr>
                    <td colspan="5">Belum ada data penjualan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>6. Pemasukan vs Pengeluaran</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Total Pemasukan</th>
                <th>Total Pengeluaran</th>
                <th>Selisih</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($selisihPemasukanPengeluaran, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
