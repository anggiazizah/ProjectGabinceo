<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Gabinceo</title>
    <style>
        @page { margin: 28px 30px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #333; }
        h1 { font-size: 16px; margin: 0; color: #E8281A; }
        h2 { font-size: 11px; margin: 18px 0 6px; color: #222; }
        .sub { color: #666; margin: 2px 0 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        th { background: #E8281A; color: #fff; padding: 4px 5px; text-align: left; font-size: 8.5px; }
        td { border-bottom: 1px solid #ddd; padding: 3px 5px; vertical-align: top; }
        tr:nth-child(even) td { background: #fafafa; }
        .r { text-align: right; }
        .c { text-align: center; }
        .total td { font-weight: bold; border-top: 1.5px solid #333; background: #f3f3f3; }
        .kosong { text-align: center; color: #888; padding: 8px; }
        .box { width: 100%; margin-bottom: 6px; }
        .box td { border: 1px solid #ddd; padding: 7px 9px; width: 25%; background: #fff; }
        .box .lbl { color: #666; font-size: 8px; }
        .box .val { font-size: 12px; font-weight: bold; }
        .neg { color: #c0392b; } .pos { color: #1e8449; }
        .break { page-break-before: always; }
        .foot { margin-top: 14px; color: #888; font-size: 8px; }
    </style>
</head>
<body>
    <h1>Laporan Gabinceo</h1>
    <div class="sub">Periode: {{ $periodeLabel }} &nbsp;|&nbsp; Dicetak: {{ $dicetakPada }}</div>

    {{-- Ringkasan --}}
    <table class="box">
        <tr>
            <td><div class="lbl">Total Pemasukan</div><div class="val">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div></td>
            <td><div class="lbl">Total Pengeluaran</div><div class="val">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div></td>
            <td><div class="lbl">Selisih</div>
                <div class="val {{ $selisihPemasukanPengeluaran < 0 ? 'neg' : 'pos' }}">Rp {{ number_format($selisihPemasukanPengeluaran, 0, ',', '.') }}</div></td>
            <td><div class="lbl">Total Hasil Produksi</div><div class="val">{{ $totalHasilProduksi }}</div></td>
        </tr>
    </table>

    {{-- 1. Pembelian --}}
    <h2>1. Laporan Pembelian Bahan</h2>
    <table>
        <thead>
            <tr>
                <th class="c" style="width:4%">No</th><th>Tanggal</th><th>Supplier</th><th>Bahan Baku</th>
                <th class="r">Jumlah</th><th class="r">Harga Satuan</th><th class="r">Total Harga</th><th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporanPembelian as $i => $r)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $r->tanggal_pembelian }}</td>
                    <td>{{ $r->nama_supplier ?? '-' }}</td>
                    <td>{{ $r->nama_bahan }}</td>
                    <td class="r">{{ $r->jumlah }} {{ $r->satuan }}</td>
                    <td class="r">Rp {{ number_format($r->harga_satuan, 0, ',', '.') }}</td>
                    <td class="r">Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $r->keterangan ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="kosong">Belum ada data pembelian bahan.</td></tr>
            @endforelse
            @if ($laporanPembelian->count())
                <tr class="total">
                    <td colspan="6" class="r">TOTAL</td>
                    <td class="r">Rp {{ number_format($totalPengeluaranPembelian, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- 2. Produksi --}}
    <h2>2. Laporan Produksi</h2>
    <table>
        <thead>
            <tr>
                <th class="c" style="width:4%">No</th><th>Tanggal</th><th>Produk</th><th>Bahan Baku</th>
                <th class="r">Bahan Digunakan</th><th class="r">Hasil Produk</th><th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporanProduksi as $i => $r)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $r->tanggal_produksi }}</td>
                    <td>{{ $r->nama_produk }}</td>
                    <td>{{ $r->nama_bahan }}</td>
                    <td class="r">{{ $r->jumlah_bahan_digunakan }} {{ $r->satuan }}</td>
                    <td class="r">{{ $r->jumlah_hasil_produk }}</td>
                    <td>{{ $r->catatan ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="kosong">Belum ada data produksi.</td></tr>
            @endforelse
            @if ($laporanProduksi->count())
                <tr class="total">
                    <td colspan="5" class="r">TOTAL</td>
                    <td class="r">{{ $totalHasilProduksi }}</td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- 3. Stok Bahan Baku --}}
    <h2 class="break">3. Stok Bahan Baku Saat Ini</h2>
    <table>
        <thead>
            <tr><th class="c" style="width:4%">No</th><th>Nama Bahan</th><th class="r">Stok</th><th class="r">Stok Minimum</th><th class="c">Status</th></tr>
        </thead>
        <tbody>
            @forelse ($stokBahanBaku as $i => $r)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $r->nama }}</td>
                    <td class="r">{{ $r->stok }} {{ $r->satuan }}</td>
                    <td class="r">{{ $r->stok_minimum }} {{ $r->satuan }}</td>
                    <td class="c {{ $r->stok <= $r->stok_minimum ? 'neg' : 'pos' }}">{{ $r->stok <= $r->stok_minimum ? 'Menipis' : 'Aman' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="kosong">Belum ada data bahan baku.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- 4. Stok Produk --}}
    <h2>4. Stok Produk Saat Ini</h2>
    <table>
        <thead>
            <tr><th class="c" style="width:4%">No</th><th>Nama Produk</th><th class="r">Harga</th><th class="r">Stok</th></tr>
        </thead>
        <tbody>
            @forelse ($stokProduk as $i => $r)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $r->nama }}</td>
                    <td class="r">Rp {{ number_format($r->harga, 0, ',', '.') }}</td>
                    <td class="r">{{ $r->stok }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="kosong">Belum ada data produk.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- 5. Penjualan per varian per bulan --}}
    <h2>5. Penjualan per Varian per Bulan</h2>
    <table>
        <thead>
            <tr><th class="c" style="width:4%">No</th><th>Bulan</th><th>Varian Produk</th><th class="r">Jumlah Terjual</th><th class="r">Total Pendapatan</th></tr>
        </thead>
        <tbody>
            @forelse ($penjualanPerBulan as $i => $r)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $r->bulan }}</td>
                    <td>{{ $r->nama_produk }}</td>
                    <td class="r">{{ $r->total_terjual }}</td>
                    <td class="r">Rp {{ number_format($r->total_pendapatan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="kosong">Belum ada data penjualan pada periode ini.</td></tr>
            @endforelse
            @if ($penjualanPerBulan->count())
                <tr class="total">
                    <td colspan="3" class="r">TOTAL</td>
                    <td class="r">{{ $penjualanPerBulan->sum('total_terjual') }}</td>
                    <td class="r">Rp {{ number_format($penjualanPerBulan->sum('total_pendapatan'), 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{-- 6. Pemasukan vs Pengeluaran --}}
    <h2>6. Pemasukan vs Pengeluaran</h2>
    <table>
        <thead><tr><th>Total Pemasukan</th><th>Total Pengeluaran</th><th>Selisih</th></tr></thead>
        <tbody>
            <tr>
                <td>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                <td class="{{ $selisihPemasukanPengeluaran < 0 ? 'neg' : 'pos' }}"><strong>Rp {{ number_format($selisihPemasukanPengeluaran, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="foot">Dokumen ini dibuat otomatis oleh sistem Gabinceo.</div>
</body>
</html>
