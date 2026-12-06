@extends('layouts.app')

@section('title', 'Detail Pre-Order ' . $preorder->kode)

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">{{ $preorder->kode }}</h4>
            <div class="text-muted small">
                Dipesan {{ $preorder->tanggal_pesan->format('d/m/Y') }} oleh {{ $preorder->user->name }} ({{ $preorder->user->email }})
                @if ($preorder->diprosesOleh)
                    &middot; diproses {{ $preorder->diprosesOleh->name }}, {{ $preorder->diproses_pada?->format('d/m/Y H:i') }}
                @endif
            </div>
        </div>
        <a href="{{ route('admin.preorder.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @include('partials.preorder_ringkasan')

    <div class="row g-3 mt-1">
        {{-- Aksi pesanan --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white"><strong>Tindakan pesanan</strong></div>
                <div class="card-body">
                    @if ($preorder->status === 'diajukan')
                        <form action="{{ route('admin.preorder.setujui', $preorder) }}" method="POST" class="mb-3"
                              onsubmit="return confirm('Setujui pre-order ini? Stok produk akan dikurangi.')">
                            @csrf @method('PATCH')
                            <button class="btn btn-success">Setujui dan kurangi stok</button>
                        </form>

                        <form action="{{ route('admin.preorder.tolak', $preorder) }}" method="POST">
                            @csrf @method('PATCH')
                            <label class="form-label">Alasan penolakan</label>
                            <textarea name="catatan_admin" rows="2"
                                      class="form-control @error('catatan_admin') is-invalid @enderror">{{ old('catatan_admin') }}</textarea>
                            @error('catatan_admin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <button class="btn btn-danger mt-2">Tolak</button>
                        </form>
                    @elseif ($preorder->status === 'disetujui')
                        <form action="{{ route('admin.preorder.diantar', $preorder) }}" method="POST"
                              onsubmit="return confirm('Tandai pesanan ini selesai diantar? Pesanan akan dicatat sebagai penjualan.')">
                            @csrf @method('PATCH')
                            <button class="btn btn-primary">Selesai (sudah diantar)</button>
                        </form>
                        @if ($preorder->metode_bayar === 'cod')
                            <div class="form-text">Pembayaran COD otomatis lunas saat selesai diantar.</div>
                        @endif
                    @else
                        <p class="text-muted mb-0">Tidak ada tindakan lanjutan untuk pesanan {{ strtolower($preorder->label_status) }}.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Verifikasi pembayaran --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white"><strong>Verifikasi pembayaran</strong></div>
                <div class="card-body">
                    @if ($preorder->bukti_bayar)
                        <a href="{{ asset('storage/' . $preorder->bukti_bayar) }}" target="_blank">
                            <img src="{{ asset('storage/' . $preorder->bukti_bayar) }}" alt="Bukti pembayaran"
                                 class="img-thumbnail mb-3" style="max-height:220px">
                        </a>
                    @else
                        <p class="text-muted">
                            {{ $preorder->metode_bayar === 'cod' ? 'Metode COD, tidak ada bukti transfer.' : 'Pembeli belum mengunggah bukti pembayaran.' }}
                        </p>
                    @endif

                    @if ($preorder->status_bayar === 'menunggu_verifikasi')
                        <form action="{{ route('admin.preorder.pembayaran', $preorder) }}" method="POST" class="d-flex gap-2">
                            @csrf @method('PATCH')
                            <button name="aksi" value="lunas" class="btn btn-success">Tandai lunas</button>
                            <button name="aksi" value="tolak" class="btn btn-outline-danger">Tolak bukti</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
