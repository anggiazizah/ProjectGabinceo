@extends('layouts.app')

@section('title', 'Es Gabin - Katalog')
@section('main_class', 'p-0')

@section('content')
@php
    $warna  = ['', 'mint', 'ube', 'coklat'];
    $role   = auth()->check() ? auth()->user()->userRole?->role?->nama : null;
    $minHarga = $produk->min('harga');
@endphp

{{-- HERO --}}
<section id="hero">
    <div class="hbgtxt">GABIN</div>
    <div class="hs hs1"></div>
    <div class="hs hs2"></div>
    <div class="container position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hbadge">
                    <div class="hbi"><i class="fa-solid fa-truck-fast"></i></div>
                    <span>Pre-order diantar ke alamatmu</span>
                </div>
                <h1 class="htitle">Biskuit gabin, <span class="hl">es krim</span> di tengahnya</h1>
                <p class="hdesc">Pilih varian favoritmu, tentukan tanggal dan jam antar, lalu kami antar. Mau beli langsung? Temui kami di SD dan CFD.</p>

                @guest
                    <a href="{{ route('register') }}" class="btn-red me-2">Daftar untuk Pre-Order <i class="fa-solid fa-arrow-right"></i></a>
                    <a href="#menu" class="btn-play"><span class="pico"><i class="fa-solid fa-ice-cream"></i></span>Lihat varian</a>
                @else
                    @if ($role === 'pembeli')
                        <a href="{{ route('pembeli.preorder.create') }}" class="btn-red me-2">Buat Pre-Order <i class="fa-solid fa-arrow-right"></i></a>
                    @else
                        <a href="{{ route('home') }}" class="btn-red me-2">Ke Dashboard <i class="fa-solid fa-arrow-right"></i></a>
                    @endif
                    <a href="#menu" class="btn-play"><span class="pico"><i class="fa-solid fa-ice-cream"></i></span>Lihat varian</a>
                @endguest

                <div class="hstats">
                    <div class="hstat"><span class="snum">{{ $produk->count() }}<em>+</em></span><small>Varian rasa</small></div>
                    <div class="sdiv"></div>
                    <div class="hstat"><span class="snum"><em>Rp</em>{{ number_format($minHarga ?? 0, 0, ',', '.') }}</span><small>Mulai dari</small></div>
                </div>
            </div>

            <div class="col-lg-6 text-center">
                <div class="hcircle">
                    <div class="gabin" style="max-width:300px"><i></i><b></b><i></i></div>
                    <div class="fcard fc1"><div class="fcoi r"><i class="fa-solid fa-truck-fast"></i></div>
                        <div><span class="fcnum">Diantar</span><span class="fcsm">sesuai jadwalmu</span></div></div>
                    <div class="fcard fc2"><div class="fcoi y"><i class="fa-solid fa-ice-cream"></i></div>
                        <div><span class="fcnum">{{ $produk->count() }} varian</span><span class="fcsm">pilih sepuasnya</span></div></div>
                    <div class="fcard fc3"><div class="fcoi g"><i class="fa-solid fa-location-dot"></i></div>
                        <div><span class="fcnum">SD &amp; CFD</span><span class="fcsm">jualan langsung</span></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- MARQUEE --}}
@if ($produk->isNotEmpty())
    <div class="mqsec">
        <div class="mqtrack">
            @for ($i = 0; $i < 2; $i++)
                @foreach ($produk as $p)
                    <span class="mqitem">{{ $p->nama }} <i class="fa-solid fa-circle"></i></span>
                @endforeach
            @endfor
        </div>
    </div>
@endif

{{-- CARA PESAN --}}
<section id="category">
    <div class="container">
        <div class="text-center mb-5">
            <span class="slbl">Cara Pesan</span>
            <h2 class="stitle">Tiga langkah, <span>es sampai</span></h2>
            <div class="sline"></div>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach ([
                ['fa-user-plus', 'Daftar dan masuk', 'Buat akun pembeli, lalu pilih varian dan jumlahnya.'],
                ['fa-calendar-check', 'Ajukan pre-order', 'Isi alamat, tanggal, jam antar, dan metode bayar. Unggah bukti bayar bila perlu.'],
                ['fa-truck-fast', 'Kami setujui dan antar', 'Admin memeriksa pesananmu, lalu mengantar sesuai jadwal.'],
            ] as [$ikon, $judul, $isi])
                <div class="col-md-4">
                    <div class="catcard h-100">
                        <div class="bico mx-auto mb-3" style="width:64px;height:64px;font-size:1.6rem"><i class="fa-solid {{ $ikon }}"></i></div>
                        <div class="catnm" style="font-size:1rem">{{ $loop->iteration }}. {{ $judul }}</div>
                        <div class="catct" style="font-size:.82rem;color:#888">{{ $isi }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- MENU --}}
<section id="menu">
    <div class="container">
        <div class="text-center mb-5">
            <span class="slbl">Katalog</span>
            <h2 class="stitle">Varian <span>Es Gabin</span></h2>
            <div class="sline"></div>
            <p class="sdesc">Stok diperbarui langsung dari penjual.</p>
        </div>

        @if ($produk->isEmpty())
            <div class="alert alert-light border text-center">Belum ada produk.</div>
        @else
            <div class="row g-4">
                @foreach ($produk as $p)
                    <div class="col-sm-6 col-lg-4">
                        <div class="mcard h-100">
                            <div class="mimg d-flex align-items-center justify-content-center">
                                @if ($p->foto)
                                    <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama }}">
                                @else
                                    <div class="gabin {{ $warna[$loop->index % 4] }}" style="max-width:150px"><i></i><b></b><i></i></div>
                                @endif
                                @if ($p->stok <= 0)
                                    <span class="mbdg" style="background:#888">Habis</span>
                                @elseif ($p->stok <= 5)
                                    <span class="mbdg hot">Sisa {{ $p->stok }}</span>
                                @else
                                    <span class="mbdg new">Tersedia</span>
                                @endif
                            </div>
                            <div class="mbody">
                                <div class="mcat">Es Gabin</div>
                                <h3 class="mtit">{{ $p->nama }}</h3>
                                <p class="mdesc">{{ $p->deskripsi ? \Illuminate\Support\Str::limit($p->deskripsi, 80) : 'Biskuit gabin dengan es krim pilihan.' }}</p>
                                <div class="mfoot">
                                    <div class="mprice">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                                    @if ($role === 'pembeli')
                                        <a href="{{ route('pembeli.preorder.create') }}" class="madd" title="Pre-order"><i class="fa-solid fa-plus"></i></a>
                                    @elseif (!$role)
                                        <a href="{{ route('login') }}" class="madd" title="Masuk untuk pre-order"><i class="fa-solid fa-plus"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- AJAKAN --}}
<section id="special">
    <div class="spbg"></div>
    <div class="container position-relative text-center">
        <span class="sptag">Pre-Order</span>
        <h2 class="sptitle">Pesan dulu, <span>kami antar</span></h2>
        <p class="spdesc mx-auto" style="max-width:520px">Tentukan sendiri tanggal dan jam antar. Pembayaran bisa transfer, QRIS, atau bayar di tempat.</p>
        @guest
            <a href="{{ route('register') }}" class="btn-red">Daftar Sekarang <i class="fa-solid fa-arrow-right"></i></a>
        @elseif ($role === 'pembeli')
            <a href="{{ route('pembeli.preorder.create') }}" class="btn-red">Buat Pre-Order <i class="fa-solid fa-arrow-right"></i></a>
        @endguest
    </div>
</section>
@endsection
