@extends('layouts.app')

@section('title', 'Buat Pre-Order')

@section('content')
<div class="container" style="max-width:900px">
    <h4 class="mb-3">Buat Pre-Order</h4>

    <form action="{{ route('pembeli.preorder.store') }}" method="POST">
        @csrf

        <div class="card mb-3">
            <div class="card-header bg-white"><strong>1. Pilih produk</strong></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Produk</th><th class="text-end">Harga</th><th class="text-end">Stok</th><th style="width:120px">Jumlah</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($produk as $p)
                            <tr>
                                <td>{{ $p->nama }}</td>
                                <td class="text-end">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                                <td class="text-end">{{ $p->stok }}</td>
                                <td>
                                    <input type="number" name="items[{{ $p->id }}]" min="0" max="{{ $p->stok }}"
                                           value="{{ old('items.' . $p->id, 0) }}" data-harga="{{ $p->harga }}"
                                           class="form-control form-control-sm qty" @disabled($p->stok <= 0)>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Perkiraan total</th>
                            <th id="total">Rp 0</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @error('items') <div class="text-danger small px-3 py-2">{{ $message }}</div> @enderror
            @error('items.*') <div class="text-danger small px-3 py-2">{{ $message }}</div> @enderror
        </div>

        <div class="card mb-3">
            <div class="card-header bg-white"><strong>2. Pengantaran</strong></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Alamat antar</label>
                    <textarea name="alamat_antar" rows="2" class="form-control @error('alamat_antar') is-invalid @enderror">{{ old('alamat_antar') }}</textarea>
                    @error('alamat_antar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal antar</label>
                        <input type="date" name="tanggal_antar" min="{{ now()->toDateString() }}" value="{{ old('tanggal_antar') }}"
                               class="form-control @error('tanggal_antar') is-invalid @enderror">
                        @error('tanggal_antar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam antar</label>
                        <input type="time" name="jam_antar" value="{{ old('jam_antar') }}"
                               class="form-control @error('jam_antar') is-invalid @enderror">
                        @error('jam_antar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Catatan (opsional)</label>
                    <input type="text" name="catatan" value="{{ old('catatan') }}" class="form-control @error('catatan') is-invalid @enderror">
                    @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-white"><strong>3. Pembayaran</strong></div>
            <div class="card-body">
                @foreach (\App\Models\Preorder::METODE as $k => $label)
                    <div class="form-check">
                        <input class="form-check-input @error('metode_bayar') is-invalid @enderror" type="radio"
                               name="metode_bayar" id="m-{{ $k }}" value="{{ $k }}" @checked(old('metode_bayar') === $k)>
                        <label class="form-check-label" for="m-{{ $k }}">{{ $label }}</label>
                    </div>
                @endforeach
                @error('metode_bayar') <div class="text-danger small">{{ $message }}</div> @enderror
                <div class="form-text">Untuk transfer dan QRIS, bukti bayar diunggah setelah pesanan dibuat.</div>
            </div>
        </div>

        <button class="btn btn-primary">Ajukan Pre-Order</button>
        <a href="{{ route('pembeli.preorder.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const inputs = document.querySelectorAll('.qty');
        const total = document.getElementById('total');
        function hitung() {
            let sum = 0;
            inputs.forEach(i => sum += (parseInt(i.value) || 0) * parseInt(i.dataset.harga));
            total.textContent = 'Rp ' + sum.toLocaleString('id-ID');
        }
        inputs.forEach(i => i.addEventListener('input', hitung));
        hitung();
    })();
</script>
@endpush
