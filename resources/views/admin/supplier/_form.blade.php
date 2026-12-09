<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" value="{{ old('nama', $s->nama ?? '') }}"
           class="form-control @error('nama') is-invalid @enderror">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="lokasi" value="{{ old('lokasi', $s->lokasi ?? '') }}"
           class="form-control @error('lokasi') is-invalid @enderror">
    @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kontak</label>
    <input type="text" name="kontak" value="{{ old('kontak', $s->kontak ?? '') }}"
           class="form-control @error('kontak') is-invalid @enderror">
    @error('kontak') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
