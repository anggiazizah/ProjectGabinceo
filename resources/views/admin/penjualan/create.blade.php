@extends('layouts.app')

@section('content')
@php
    $produkJs  = $produk->map(fn ($x) => ['id' => $x->id, 'nama' => $x->nama, 'harga' => $x->harga, 'stok' => $x->stok])->values();
    $itemsLama = old('items', [['produk_id' => '', 'jumlah' => 1]]);
@endphp

<div class="container" style="max-width:900px">
    <h4 class="mb-3">Tambah Penjualan</h4>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($produk->isEmpty())
        <div class="alert alert-warning">Belum ada produk dengan stok. Tambahkan atau isi stok produk dulu.</div>
    @endif

    <form method="POST" action="{{ route('penjualan.store') }}">
        @csrf

        @include('admin.penjualan._form')

        <h5 class="mt-4">Produk yang Dijual</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th style="width:120px">Jumlah</th>
                        <th style="width:150px">Harga</th>
                        <th style="width:150px">Subtotal</th>
                        <th style="width:60px"></th>
                    </tr>
                </thead>
                <tbody id="item-body"></tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold">Total</td>
                        <td colspan="2" class="fw-bold" id="total">Rp 0</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <button type="button" id="tambah" class="btn btn-outline-primary btn-sm mb-4">+ Tambah Produk</button>

        <div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
(function () {
    const produk    = @json($produkJs);
    const itemsLama = @json($itemsLama);
    const body      = document.getElementById('item-body');
    let idx = 0;

    const rupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

    function hitung() {
        let total = 0;
        body.querySelectorAll('tr').forEach((tr) => {
            const sel = tr.querySelector('select');
            const jml = parseInt(tr.querySelector('input').value) || 0;
            const p   = produk.find((x) => String(x.id) === sel.value);
            const sub = p ? p.harga * jml : 0;

            tr.querySelector('.harga').textContent    = p ? rupiah(p.harga) : '-';
            tr.querySelector('.subtotal').textContent = p ? rupiah(sub) : '-';
            total += sub;
        });
        document.getElementById('total').textContent = rupiah(total);
    }

    function tambah(item) {
        const i  = idx++;
        const tr = document.createElement('tr');

        const tdProduk = document.createElement('td');
        const sel = document.createElement('select');
        sel.name = 'items[' + i + '][produk_id]';
        sel.className = 'form-select';
        sel.add(new Option('-- pilih produk --', ''));
        produk.forEach((p) => sel.add(new Option(p.nama + ' (stok ' + p.stok + ')', p.id)));
        sel.value = item.produk_id || '';
        sel.addEventListener('change', hitung);
        tdProduk.appendChild(sel);

        // kolom jumlah
        const tdJumlah = document.createElement('td');
        const inp = document.createElement('input');
        inp.type = 'number';
        inp.min = 1;
        inp.name = 'items[' + i + '][jumlah]';
        inp.value = item.jumlah || 1;
        inp.className = 'form-control';
        inp.addEventListener('input', hitung);
        tdJumlah.appendChild(inp);

        const tdHarga = document.createElement('td');
        tdHarga.className = 'harga';
        const tdSub = document.createElement('td');
        tdSub.className = 'subtotal';

        const tdAksi = document.createElement('td');
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-danger btn-sm';
        btn.textContent = 'X';
        btn.addEventListener('click', () => {
            if (body.children.length > 1) {
                tr.remove();
                hitung();
            }
        });
        tdAksi.appendChild(btn);

        tr.append(tdProduk, tdJumlah, tdHarga, tdSub, tdAksi);
        body.appendChild(tr);
        hitung();
    }

    document.getElementById('tambah').addEventListener('click', () => tambah({}));
    Object.values(itemsLama).forEach(tambah);
})();
</script>
@endsection
