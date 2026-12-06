<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produksi</title>
</head>
<body>
    <h2>Data Produksi</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('admin.produksi.create') }}">+ Tambah Produksi</a>
    <a href="{{ route('admin.pembelian-bahan.index') }}">Ke Pembelian Bahan</a>
    <a href="{{ route('admin.laporan.index') }}">Ke Laporan</a>

    <table border="1" cellpadding="6" cellspacing="0" style="margin-top: 12px;">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Bahan Baku Digunakan</th>
                <th>Jumlah Bahan</th>
                <th>Hasil Produk</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produksis as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->tanggal_produksi }}</td>
                    <td>{{ $item->produk->nama ?? '-' }}</td>
                    <td>{{ $item->bahanBaku->nama ?? '-' }}</td>
                    <td>{{ $item->jumlah_bahan_digunakan }} {{ $item->bahanBaku->satuan ?? '' }}</td>
                    <td>{{ $item->jumlah_hasil_produk }}</td>
                    <td>{{ $item->catatan ?? '-' }}</td>
                    <td>
                        <form action="{{ route('admin.produksi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data produksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data produksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
