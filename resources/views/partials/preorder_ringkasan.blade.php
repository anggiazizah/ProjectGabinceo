<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-header bg-white"><strong>Item pesanan</strong></div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Produk</th><th class="text-end">Harga</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($preorder->details as $d)
                            <tr>
                                <td>{{ $d->produk->nama }}</td>
                                <td class="text-end">Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                                <td class="text-end">{{ $d->qty }}</td>
                                <td class="text-end">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end">Rp {{ number_format($preorder->total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header bg-white"><strong>Pengantaran</strong></div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><span class="text-muted small d-block">Tanggal dan jam antar</span>
                    {{ $preorder->tanggal_antar->format('d/m/Y') }}, {{ $preorder->jam }}</li>
                <li class="list-group-item"><span class="text-muted small d-block">Alamat</span>
                    {!! nl2br(e($preorder->alamat_antar)) !!}</li>
                @if ($preorder->catatan)
                    <li class="list-group-item"><span class="text-muted small d-block">Catatan pembeli</span>
                        {{ $preorder->catatan }}</li>
                @endif
            </ul>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-white"><strong>Status</strong></div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">Pesanan
                    <span class="badge bg-{{ $preorder->badge_status }}">{{ $preorder->label_status }}</span></li>
                <li class="list-group-item d-flex justify-content-between">Pembayaran ({{ $preorder->label_metode }})
                    <span class="badge bg-{{ $preorder->badge_bayar }}">{{ $preorder->label_bayar }}</span></li>
                @if ($preorder->catatan_admin)
                    <li class="list-group-item"><span class="text-muted small d-block">Catatan admin</span>
                        {{ $preorder->catatan_admin }}</li>
                @endif
            </ul>
        </div>
    </div>
</div>
