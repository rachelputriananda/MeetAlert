<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title') - MeetAlert</title>
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/css/meetalert.css?v=18">
    @include('partials.pwa')
</head>
<body>
    <div class="auth auth-{{ $variant ?? 'login' }}">
        <header class="cover auth-cover">
            <span class="auth-ring" aria-hidden="true"></span>
            <a class="auth-brand" href="{{ route('login') }}">
                <span class="auth-logo"><img src="/icons/icon-192.png" alt="" width="48" height="48"></span>
                <span class="auth-brand-text">
                    <span class="auth-name">MeetAlert</span>
                    <span class="auth-by">Pengingat agenda kantor</span>
                </span>
            </a>
            <div class="auth-hello">
                <p class="auth-kicker">@yield('kicker')</p>
                <p class="auth-headline">@yield('headline')</p>
            </div>

            {{-- Contoh tampilan pita "Berikutnya" dari dalam aplikasi (desktop saja), ditandai sebagai contoh. --}}
            <div class="auth-preview" aria-hidden="true">
                <div class="next">
                    <span class="next-line"><span class="next-time num">09.00</span><span class="next-until">dalam 25 menit</span></span>
                    <span class="next-title">Rapat mingguan tim</span>
                </div>
                <p class="auth-by">Contoh tampilan</p>
            </div>
        </header>

        <main class="auth-page" id="main">
            <div class="auth-form">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        // Status memuat pada tombol kirim dan tombol lihat password.
        document.querySelectorAll('form[data-busy]').forEach(function (form) {
            form.addEventListener('submit', function () {
                const button = form.querySelector('[type="submit"]');
                if (!form.checkValidity() || !button) return;
                button.disabled = true;
                button.textContent = form.dataset.busy;
            });
        });
        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(button.getAttribute('aria-controls'));
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(show));
                button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                button.querySelector('[data-eye]').hidden = show;
                button.querySelector('[data-eye-off]').hidden = !show;
            });
        });
    </script>
</body>
</html>
