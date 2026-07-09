<!DOCTYPE html>
<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="/assets/" data-template="vertical-menu-template">
<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield('title') - POS System</title>
    <meta name="description" content="Point of Sale System" />
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.style')
    
    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
    
    <!-- Dinamis CSS Khusus Halaman Kasir -->
    @stack('style')

    <style>
        body { background-color: #f8f9fa; }
        .pos-header {
            background-color: #fff;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        .pos-header .logo-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: #198074;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .layout-page { padding-left: 0 !important; }
    </style>
</head>

<body>
    <!-- Header Khusus POS -->
    <div class="pos-header">
        <div class="logo-brand">
            <i class="ti ti-building-hospital"></i> Kasir Apotek Rizki
        </div>
        <div>
            <!-- Tombol Retur Kasir -->
            <button type="button" class="btn btn-outline-primary btn-sm fw-bold me-2" data-bs-toggle="modal" data-bs-target="#modalReturPenjualan">
                <i class="ti ti-arrow-back-up me-1"></i> Retur Penjualan
            </button>
            <!-- Tombol Kembali ke Dashboard -->
            <a href="{{ route('dashboard') }}" class="btn btn-outline-danger btn-sm fw-bold">
                <i class="ti ti-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Main Content POS -->
    <div class="container-fluid px-4 pb-4">
        @yield('content')
    </div>

    @include('layouts.script')
    
    <!-- Dinamis JS Khusus Halaman Kasir -->
    @stack('myscript')
</body>
</html>
