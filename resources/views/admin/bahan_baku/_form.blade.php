@csrf

<div class="mb-3">
    <label class="form-label">Nama Bahan</label>
    <input type="text" name="nama" value="{{ old('nama', $bahan->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Supplier</label>
    <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
        <option value="">-- pilih supplier --</option>
        @foreach ($supplier as $sp)
            <option value="{{ $sp->id }}" @selected(old('supplier_id', $bahan->supplier_id ?? '') == $sp->id)>{{ $sp->nama }}</option>
        @endforeach
    </select>
    @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Satuan</label>
    <input type="text" name="satuan" list="daftar-satuan" value="{{ old('satuan', $bahan->satuan ?? '') }}"
           class="form-control @error('satuan') is-invalid @enderror" placeholder="kg, liter, pcs, gram...">
    <datalist id="daftar-satuan">
        @foreach (['kg', 'gram', 'liter', 'ml', 'pcs', 'botol', 'pack'] as $s)
            <option value="{{ $s }}">
        @endforeach
    </datalist>
    @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" step="0.01" min="0" name="stok" value="{{ old('stok', $bahan->stok ?? 0) }}"
               class="form-control @error('stok') is-invalid @enderror">
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok Minimum</label>
        <input type="number" step="0.01" min="0" name="stok_minimum" value="{{ old('stok_minimum', $bahan->stok_minimum ?? 0) }}"
               class="form-control @error('stok_minimum') is-invalid @enderror">
        @error('stok_minimum') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Bahan ditandai "Menipis" bila stok sama dengan atau di bawah angka ini.</div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea name="keterangan" rows="2" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $bahan->keterangan ?? '') }}</textarea>
    @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.bahan-baku.index') }}" class="btn btn-secondary">Batal</a>
