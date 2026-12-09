@extends('layouts.app')

@section('title', 'Pre-Order ' . $preorder->kode)

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">{{ $preorder->kode }}</h4>
            <div class="text-muted small">Dipesan {{ $preorder->tanggal_pesan->format('d/m/Y') }}</div>
        </div>
        <a href="{{ route('pembeli.preorder.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    @include('partials.preorder_ringkasan')

    @if ($preorder->bukti_bayar || $preorder->bolehUploadBukti())
        <div class="card mt-3" style="max-width:520px">
            <div class="card-header bg-white"><strong>Bukti pembayaran</strong></div>
            <div class="card-body">
                @if ($preorder->bukti_bayar)
                    <a href="{{ asset('storage/' . $preorder->bukti_bayar) }}" target="_blank">
                        <img src="{{ asset('storage/' . $preorder->bukti_bayar) }}" alt="Bukti pembayaran"
                             class="img-thumbnail mb-3" style="max-height:200px">
                    </a>
                @endif

                @if ($preorder->bolehUploadBukti())
                    <form action="{{ route('pembeli.preorder.bukti', $preorder) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="bukti_bayar" accept="image/*"
                               class="form-control @error('bukti_bayar') is-invalid @enderror">
                        @error('bukti_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <button class="btn btn-primary mt-2">
                            {{ $preorder->bukti_bayar ? 'Unggah ulang' : 'Unggah bukti' }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
