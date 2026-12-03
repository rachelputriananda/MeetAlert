<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title') - MeetAlert</title>
    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" href="/css/meetalert.css?v=10">
    @include('partials.pwa')
</head>
<body>
    <div class="auth">
        <header class="cover auth-cover">
            <a class="brand" href="{{ route('login') }}">
                <img src="/icons/icon-192.png" alt="" width="44" height="44">
                MeetAlert
            </a>
            <p class="auth-tag">Pengingat jadwal meeting menjadi lebih mudah dan teratur.</p>

            {{-- Contoh tampilan pita "Berikutnya" dari dalam aplikasi, ditandai sebagai contoh. --}}
            <div class="auth-preview" aria-hidden="true">
                <div class="next">
                    <span class="next-line"><span class="next-time num">09.00</span><span class="next-until">dalam 25 menit</span></span>
                    <span class="next-title">Rapat mingguan tim</span>
                </div>
                <p class="auth-tag" style="font-size: 13px;">Contoh tampilan</p>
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
