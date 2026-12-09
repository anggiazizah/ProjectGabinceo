<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Gabinceo')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800|playfair-display:700,900|dancing-script:600" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    {{-- Tema Sarab (aset lokal di public/sarab) --}}
    <link rel="stylesheet" href="{{ asset('sarab/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sarab/css/style.css') }}">

    <style>
        body { background: var(--light); color: #444; }
        main.app-main { padding-top: 2rem; padding-bottom: 3rem; }
        main.app-main.p-0 { padding: 0 !important; }

        /* Samakan komponen Bootstrap dengan palet Sarab */
        .btn-primary {
            --bs-btn-bg: var(--primary); --bs-btn-border-color: var(--primary);
            --bs-btn-hover-bg: #c01e12; --bs-btn-hover-border-color: #c01e12;
            --bs-btn-active-bg: #c01e12; --bs-btn-active-border-color: #c01e12;
            --bs-btn-disabled-bg: var(--primary); --bs-btn-disabled-border-color: var(--primary);
            font-weight: 600;
        }
        .btn-outline-primary {
            --bs-btn-color: var(--primary); --bs-btn-border-color: var(--primary);
            --bs-btn-hover-bg: var(--primary); --bs-btn-hover-border-color: var(--primary);
            --bs-btn-active-bg: var(--primary); --bs-btn-active-border-color: var(--primary);
            font-weight: 600;
        }
        a { color: var(--primary); }
        .table > :not(caption) > * > * { padding: .7rem .75rem; }
        .card { border: 0; border-radius: 15px; box-shadow: 0 4px 22px rgba(0,0,0,.07); overflow: hidden; }
        .card-header { border-bottom: 1px solid #f0e8de; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 .2rem rgba(232,40,26,.15); }
        .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }
        .gb-stat { border-left: 4px solid var(--primary); }
        .gb-display { font-family: 'Playfair Display', serif; font-weight: 900; }
        .page-link { color: var(--primary); }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); color: #fff; }
        .bsub { letter-spacing: 1.5px; }
        .nav-user { padding: 26px 13px !important; font-size: .87rem; font-weight: 500; }

        /* Ilustrasi gabin: dua biskuit dengan es krim di tengah */
        .gabin { display: inline-block; width: 100%; max-width: 280px; }
        .gabin i { display: block; height: 38px; background: #d9a566; border-radius: 9px;
                   background-image: radial-gradient(circle, rgba(0,0,0,.14) 1.5px, transparent 2px);
                   background-size: 12px 12px; }
        .gabin b { display: block; height: 58px; margin: -6px 9px; background: #f7a8c4; border-radius: 6px 6px 24px 24px; }
        .gabin.mint b { background: #8fd8c6; }
        .gabin.ube b { background: #b79ae0; }
        .gabin.coklat b { background: #8b5a44; }

        /* ===== Navbar: dropdown, CTA, mobile (melengkapi gaya Sarab) ===== */
        .navbar-nav .nav-link.dropdown-toggle::after {
            position: static; transform: none; width: auto; height: auto; background: none; border-radius: 0;
            content: ""; display: inline-block; margin-left: .4em; vertical-align: .15em;
            border-top: .3em solid; border-right: .3em solid transparent; border-bottom: 0; border-left: .3em solid transparent;
        }
        .navbar-nav .nav-link.dropdown-toggle:hover::after,
        .navbar-nav .nav-link.dropdown-toggle.active::after,
        .navbar-nav .nav-link.dropdown-toggle.show::after { width: auto; }
        .navbar-nav .nav-link.dropdown-toggle.active,
        .navbar-nav .nav-link.dropdown-toggle.show { color: var(--primary) !important; }
        .navbar .dropdown-menu { border: 0; border-radius: 12px; box-shadow: var(--shadow); padding: .5rem; margin-top: 0; }
        .navbar .dropdown-item { border-radius: 8px; font-size: .87rem; font-weight: 500; padding: .5rem .85rem; margin-right: 0; color: #333; }
        .navbar .dropdown-item i { width: 1.4rem; color: var(--primary); }
        .navbar .dropdown-item:hover, .navbar .dropdown-item:focus { background: var(--cream2); color: var(--primary); }
        .navbar .dropdown-item.active, .navbar .dropdown-item:active { background: var(--primary); color: #fff; }
        .navbar .dropdown-item.active i, .navbar .dropdown-item:active i { color: #fff; }
        .navbar-nav .nav-link.nav-cta { padding: 10px 20px !important; }
        @media (max-width: 991.98px) {
            .navbar-nav .nav-link, .nav-user { padding: 12px 8px !important; }
            .navbar-nav .nav-link.nav-cta { display: inline-block; margin: 8px 0 12px; }
            .navbar .dropdown-menu { box-shadow: none; background: var(--cream); }
        }

        /* Kepala tabel mengikuti palet krem Sarab */
        .table > thead > tr > th {
            background: var(--cream2); color: var(--dark); font-size: .78rem;
            text-transform: uppercase; letter-spacing: .5px; border-bottom: 0;
        }

        /* ===== Tombol WhatsApp mengambang ===== */
        .wa-float {
            position: fixed; right: 22px; bottom: 84px; z-index: 9990;
            width: 56px; height: 56px; border-radius: 50%;
            background: #25d366; color: #fff !important; text-decoration: none;
            display: flex; align-items: center; justify-content: center;
            font-size: 30px; box-shadow: 0 6px 18px rgba(0,0,0,.28);
            transition: transform .2s;
        }
        .wa-float:hover { transform: scale(1.1); color: #fff; }
        .wa-float::before {
            content: ""; position: absolute; inset: 0; border-radius: 50%;
            background: #25d366; z-index: -1; animation: wa-pulse 2s infinite;
        }
        .wa-float .wa-label {
            position: absolute; right: 68px; white-space: nowrap;
            background: #fff; color: #333; font-size: .8rem; font-weight: 600;
            padding: 6px 12px; border-radius: 8px; box-shadow: 0 4px 14px rgba(0,0,0,.15);
            opacity: 0; transform: translateX(8px); pointer-events: none; transition: .2s;
        }
        .wa-float:hover .wa-label { opacity: 1; transform: translateX(0); }
        @keyframes wa-pulse {
            0%   { transform: scale(1);   opacity: .55; }
            70%  { transform: scale(1.6); opacity: 0; }
            100% { transform: scale(1.6); opacity: 0; }
        }
        @media (prefers-reduced-motion: reduce) { .wa-float::before { animation: none; } }
    </style>
    @stack('styles')
</head>
<body>
    <div id="app" class="d-flex flex-column min-vh-100">

        {{-- Top bar (struktur Sarab: info di kiri, tag + sosial media di kanan) --}}
        <div id="topbar" class="d-none d-md-block">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="top-contact d-flex flex-wrap">
                        <span><i class="fa-solid fa-truck-fast"></i>Pre-order diantar ke alamatmu</span>
                        <span><i class="fa-solid fa-location-dot"></i>Jualan langsung di SD dan CFD</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="ttag"><i class="fa-solid fa-fire me-1"></i>Pre-order dibuka!</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg" id="nav">
            <div class="container">
                <a class="navbar-brand blogo" href="{{ route('katalog') }}">
                    <span class="bico"><i class="fa-solid fa-ice-cream"></i></span>
                    <span>
                        <span class="bname d-block lh-1">Gabin<span>ceo</span></span>
                        <span class="bsub">Pre-order &amp; antar</span>
                    </span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}" href="{{ route('katalog') }}">Katalog</a>
                        </li>
                        @auth
                            @php $role = auth()->user()->userRole?->role?->nama; @endphp

                            @if ($role === 'admin')
                                @php
                                    $menunggu       = \App\Models\Preorder::where('status', 'diajukan')->count();
                                    $masterAktif    = request()->routeIs('admin.produk.*', 'admin.bahan-baku.*', 'supplier.*');
                                    $transaksiAktif = request()->routeIs('admin.preorder.*', 'penjualan.*', 'admin.pembelian-bahan.*', 'admin.produksi.*');
                                @endphp
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a></li>

                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ $masterAktif ? 'active' : '' }}" href="#" role="button"
                                       data-bs-toggle="dropdown" aria-expanded="false">Master Data</a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}" href="{{ route('admin.produk.index') }}"><i class="fa-solid fa-ice-cream"></i>Produk</a></li>
                                        <li><a class="dropdown-item {{ request()->routeIs('admin.bahan-baku.*') ? 'active' : '' }}" href="{{ route('admin.bahan-baku.index') }}"><i class="fa-solid fa-wheat-awn"></i>Bahan Baku</a></li>
                                        <li><a class="dropdown-item {{ request()->routeIs('supplier.*') ? 'active' : '' }}" href="{{ route('supplier.index') }}"><i class="fa-solid fa-truck-field"></i>Supplier</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle {{ $transaksiAktif ? 'active' : '' }}" href="#" role="button"
                                       data-bs-toggle="dropdown" aria-expanded="false">
                                        Transaksi
                                        @if ($menunggu > 0)
                                            <span class="badge rounded-pill bg-danger">{{ $menunggu }}</span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item {{ request()->routeIs('admin.preorder.*') ? 'active' : '' }}" href="{{ route('admin.preorder.index') }}">
                                                <i class="fa-solid fa-calendar-check"></i>Pre-Order
                                                @if ($menunggu > 0)
                                                    <span class="badge rounded-pill bg-danger ms-1">{{ $menunggu }}</span>
                                                @endif
                                            </a>
                                        </li>
                                        <li><a class="dropdown-item {{ request()->routeIs('penjualan.*') ? 'active' : '' }}" href="{{ route('penjualan.index') }}"><i class="fa-solid fa-cash-register"></i>Penjualan</a></li>
                                        <li><a class="dropdown-item {{ request()->routeIs('admin.pembelian-bahan.*') ? 'active' : '' }}" href="{{ route('admin.pembelian-bahan.index') }}"><i class="fa-solid fa-basket-shopping"></i>Pembelian Bahan</a></li>
                                        <li><a class="dropdown-item {{ request()->routeIs('admin.produksi.*') ? 'active' : '' }}" href="{{ route('admin.produksi.index') }}"><i class="fa-solid fa-industry"></i>Produksi</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">Laporan</a></li>
                            @elseif ($role === 'pembeli')
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pembeli.dashboard') ? 'active' : '' }}" href="{{ route('pembeli.dashboard') }}">Dashboard</a></li>
                                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pembeli.preorder.index', 'pembeli.preorder.show') ? 'active' : '' }}" href="{{ route('pembeli.preorder.index') }}">Pre-Order Saya</a></li>
                                <li class="nav-item"><a class="nav-link nav-cta" href="{{ route('pembeli.preorder.create') }}">Pre-Order</a></li>
                            @endif

                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link nav-user dropdown-toggle" href="#" role="button"
                                   data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </div>
                            </li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                            @if (Route::has('register'))
                                <li class="nav-item"><a class="nav-link nav-cta" href="{{ route('register') }}">Daftar</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <main class="app-main @yield('main_class') flex-grow-1">
            @if (session('status') || session('error'))
                <div class="container">@include('partials.flash')</div>
            @endif
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer>
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="fnm">Gabin<span>ceo</span></div>
                        <p class="fdesc">Biskuit gabin dengan es krim di tengahnya. Pesan lewat pre-order dan kami antar ke alamatmu, atau beli langsung di tempat jualan kami.</p>
                    </div>
                    <div class="col-6 col-lg-3">
                        <h6 class="ftit">Menu</h6>
                        <ul class="flinks p-0">
                            <li><a href="{{ route('katalog') }}"><i class="fa-solid fa-chevron-right"></i>Katalog</a></li>
                            @guest
                                <li><a href="{{ route('login') }}"><i class="fa-solid fa-chevron-right"></i>Masuk</a></li>
                                <li><a href="{{ route('register') }}"><i class="fa-solid fa-chevron-right"></i>Daftar</a></li>
                            @else
                                <li><a href="{{ route('home') }}"><i class="fa-solid fa-chevron-right"></i>Dashboard</a></li>
                            @endguest
                        </ul>
                    </div>
                    <div class="col-6 col-lg-4">
                        <h6 class="ftit">Info</h6>
                        <div class="fci">
                            <div class="fciico"><i class="fa-solid fa-truck-fast"></i></div>
                            <div class="fciinfo"><strong>Pre-order</strong>Diantar sesuai tanggal dan jam pilihanmu</div>
                        </div>
                        <div class="fci">
                            <div class="fciico"><i class="fa-solid fa-location-dot"></i></div>
                            <div class="fciinfo"><strong>Jualan langsung</strong>SD, CFD, dan lokasi lain</div>
                        </div>
                        <div class="fci">
                            <div class="fciico"><a href="https://www.instagram.com/gabinceo.id?bqrl=cHYzcXpxY2RnNQ%3D%3D&utm_source=qr" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></div>
                            <div class="fciinfo"><strong>Instagram</strong>@gabinceo.id</div>
                        </div>
                        <div class="fci">
                            <div class="fciico"><a href="https://wa.link/1dr4jc" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></div>
                            <div class="fciinfo"><strong>WhatsApp</strong>+62 812-3456-7890</div>
                        </div>
                    </div>
                </div>
                <div class="fbot d-flex flex-wrap justify-content-between">
                    <p>&copy; {{ date('Y') }} <span>Gabinceo</span>. Project UAS Pemrograman Web.</p>
                    <p>Tema tampilan: Sarab (ThemeWagon)</p>
                </div>
            </div>
        </footer>
    </div>
    {{-- Tombol WhatsApp mengambang (tamu & pembeli saja, tidak untuk admin) --}}
    @if (! auth()->check() || auth()->user()->userRole?->role?->nama === 'pembeli')
        <a href="https://wa.link/1dr4jc" class="wa-float" target="_blank" rel="noopener noreferrer" aria-label="Chat via WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
            <span class="wa-label">Chat kami di WhatsApp</span>
        </a>
    @endif
    {{-- Tombol kembali ke atas + bayangan navbar saat scroll (versi ringkas dari main.js Sarab) --}}
    <button id="btt" type="button" aria-label="Kembali ke atas"><i class="fa-solid fa-chevron-up"></i></button>
    <script>
        (function () {
            var nav = document.getElementById('nav'), btt = document.getElementById('btt');
            function onScroll() {
                nav.classList.toggle('scrolled', window.scrollY > 60);
                btt.classList.toggle('show', window.scrollY > 300);
            }
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
            btt.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        })();
    </script>
    @stack('scripts')
</body>
</html>
