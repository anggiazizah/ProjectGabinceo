<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pembelian Bahan Baku</title>
</head>
<body>
    <h2>Tambah Pembelian Bahan Baku</h2>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.pembelian-bahan.store') }}" method="POST">
        @csrf

        <p>
            <label>Supplier (Opsional):</label><br>
            <select name="supplier_id">
                <option value="">-- Pilih Supplier --</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->nama }}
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
            <label>Jumlah:</label><br>
            <input type="number" step="any" name="jumlah" value="{{ old('jumlah') }}" required>
        </p>

        <p>
            <label>Harga Satuan:</label><br>
            <input type="number" step="any" name="harga_satuan" value="{{ old('harga_satuan') }}" required>
        </p>

        <p>
            <label>Tanggal Pembelian:</label><br>
            <input type="date" name="tanggal_pembelian" value="{{ old('tanggal_pembelian', date('Y-m-d')) }}" required>
        </p>

        <p>
            <label>Keterangan:</label><br>
            <textarea name="keterangan" rows="2">{{ old('keterangan') }}</textarea>
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('admin.pembelian-bahan.index') }}">Kembali</a>
    </form>
</body>
</html>
