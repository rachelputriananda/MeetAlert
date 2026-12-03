    <!-- PWA MeetAlert (dipakai semua halaman) -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#5c2234">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="MeetAlert">
    <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/service-worker.js')
                    .catch(function (error) {
                        console.log('Pendaftaran PWA gagal:', error);
                    });
            });
        }
    </script>
