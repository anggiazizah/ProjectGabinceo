<label>Nama</label>
<input name="nama"
  value="{{ old('nama', $s->nama ?? '') }}">
@error('nama') <small>{{ $message }}</small> @enderror

<label>Lokasi</label>
<input name="lokasi"
  value="{{ old('lokasi', $s->lokasi ?? '') }}">

<label>Kontak</label>
<input name="kontak"
  value="{{ old('kontak', $s->kontak ?? '') }}">
