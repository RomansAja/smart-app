<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/toast.css') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

    <div class="auth-container">
        @yield('content')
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
</body>
</html>