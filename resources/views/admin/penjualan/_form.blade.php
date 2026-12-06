@php
    $metode = old('metode_bayar', $p->metode_bayar ?? 'cash');
    $status = old('status_bayar', $p->status_bayar ?? 'lunas');
@endphp

<div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal"
           value="{{ old('tanggal', isset($p) ? $p->tanggal->format('Y-m-d') : now()->toDateString()) }}"
           class="form-control @error('tanggal') is-invalid @enderror">
    @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="lokasi_jual" value="{{ old('lokasi_jual', $p->lokasi_jual ?? '') }}"
           placeholder="Contoh: Kampus B, SD..."
           class="form-control @error('lokasi_jual') is-invalid @enderror">
    @error('lokasi_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Metode Pembayaran</label>
        <select name="metode_bayar" class="form-select @error('metode_bayar') is-invalid @enderror">
            <option value="cash" @selected($metode === 'cash')>Cash</option>
            <option value="qris" @selected($metode === 'qris')>QRIS</option>
        </select>
        @error('metode_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Status Pembayaran</label>
        <select name="status_bayar" class="form-select @error('status_bayar') is-invalid @enderror">
            <option value="lunas" @selected($status === 'lunas')>Lunas</option>
            <option value="belum_lunas" @selected($status === 'belum_lunas')>Belum lunas</option>
        </select>
        @error('status_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
