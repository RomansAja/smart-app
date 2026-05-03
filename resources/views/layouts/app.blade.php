<!DOCTYPE html>
<html>
<head>
    <title>SMART | @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/button.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/dropdown.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/mobile-card.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/modal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/form.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/toast.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/breadcrumb.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/checkbox.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/container.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layouts/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/penilaian-risiko.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/pengguna.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/jabatan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/beranda.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/laporan-risiko.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/penilaian-mandiri.css') }}">
    <link rel="stylesheet" href="{{ asset('css/utilities/text.css') }}">
    <link rel="stylesheet" href="{{ asset('css/utilities/responsive.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0;">

    @include('components.navbar')

    <div class="app-wrapper">
        @include('components.sidebar')

        <main class="main-content">
            @yield('content')
        </main>
    </div>

    @if (session('success'))
        <div class="toast toast-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="toast toast-error">
            {{ session('error') }}
        </div>
    @endif

    <x-modals.delete />
    <script id="smooth-toast">
    document.addEventListener("DOMContentLoaded", () => {
        const toasts = document.querySelectorAll('.toast');

        toasts.forEach(toast => {
            // trigger muncul
            setTimeout(() => {
                toast.classList.add('show');
            }, 50);

            // trigger hilang
            setTimeout(() => {
                toast.classList.remove('show');
                toast.classList.add('hide');

                // hapus dari DOM setelah animasi
                setTimeout(() => toast.remove(), 400);
            }, 3000);
        });
    });
    </script>
    <script src="{{ asset('js/dropdown.js') }}"></script>
    <script src="{{ asset('js/modal.js') }}"></script>
</body>
</html>