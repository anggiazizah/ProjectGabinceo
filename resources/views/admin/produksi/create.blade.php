<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produksi</title>
</head>
<body>
    <h2>Tambah Produksi</h2>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.produksi.store') }}" method="POST">
        @csrf

        <p>
            <label>Produk:</label><br>
            <select name="produk_id" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($produks as $produk)
                    <option value="{{ $produk->id }}" {{ old('produk_id') == $produk->id ? 'selected' : '' }}>
                        {{ $produk->nama }} (Stok: {{ $produk->stok }})
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Bahan Baku:</label><br>
            <select name="bahan_baku_id" required>
                <option value="">-- Pilih Bahan Baku --</option>
                @foreach($bahanBakus as $bahan)
                    <option value="{{ $bahan->id }}" {{ old('bahan_baku_id') == $bahan->id ? 'selected' : '' }}>
                        {{ $bahan->nama }} (Stok: {{ $bahan->stok }} {{ $bahan->satuan }})
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Jumlah Bahan Digunakan:</label><br>
            <input type="number" step="any" name="jumlah_bahan_digunakan" value="{{ old('jumlah_bahan_digunakan') }}" required>
        </p>

        <p>
            <label>Jumlah Hasil Produk:</label><br>
            <input type="number" name="jumlah_hasil_produk" value="{{ old('jumlah_hasil_produk') }}" required>
        </p>

        <p>
            <label>Tanggal Produksi:</label><br>
            <input type="date" name="tanggal_produksi" value="{{ old('tanggal_produksi', date('Y-m-d')) }}" required>
        </p>

        <p>
            <label>Catatan:</label><br>
            <textarea name="catatan" rows="2">{{ old('catatan') }}</textarea>
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('admin.produksi.index') }}">Kembali</a>
    </form>
</body>
</html>
