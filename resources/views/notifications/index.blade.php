<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifikasi & Suara Alarm</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #fff5f6;
            color: #3d2930;
            min-height: 100vh;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 17px 5%;
            background: white;
            border-bottom: 1px solid #f1dfe5;
            position: relative;
            z-index: 20;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .btn-kembali {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            text-decoration: none;
            color: #541b2b;
            background: #fff5f6;
            border-radius: 50%;
            font-size: 25px;
            line-height: 1;
            padding: 0;
            flex-shrink: 0;
        }

        .btn-kembali span {
            display: block;
            transform: translateY(-2px);
        }

        .btn-kembali:hover {
            background: #f8e5eb;
        }

        .header-title {
            color: #541b2b;
            font-size: 21px;
            font-weight: bold;
        }

        .menu-settings {
            position: relative;
            flex-shrink: 0;
        }

        .btn-menu {
            width: 40px;
            height: 40px;
            border: none;
            background: #fff5f6;
            color: #541b2b;
            border-radius: 50%;
            font-size: 23px;
            cursor: pointer;
        }

        .dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 48px;
            width: 210px;
            background: white;
            border: 1px solid #f1dfe5;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,.10);
            overflow: hidden;
        }

        .dropdown.show {
            display: block;
        }

        .dropdown a,
        .dropdown button {
            display: block;
            width: 100%;
            padding: 13px 16px;
            text-align: left;
            text-decoration: none;
            color: #541b2b;
            background: white;
            border: none;
            font-size: 14px;
            cursor: pointer;
        }

        .dropdown a:hover,
        .dropdown button:hover {
            background: #fff5f6;
        }

        .main {
            width: 90%;
            max-width: 1050px;
            margin: 30px auto;
        }

        .sound-box {
            background: white;
            padding: 22px;
            border-radius: 15px;
            margin-bottom: 22px;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
        }

        .sound-box h3 {
            color: #541b2b;
            font-size: 17px;
            margin-bottom: 18px;
        }

        .sound-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .sound-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 15px;
            border: 1px solid #f1dfe5;
            border-radius: 10px;
            cursor: pointer;
            transition: .2s;
        }

        .sound-option:hover {
            background: #fff5f6;
            border-color: #c45d78;
        }

        .sound-option.selected {
            background: #fff5f6;
            border-color: #873b50;
        }

        .sound-option input {
            display: none;
        }

        .custom-radio {
            width: 20px;
            height: 20px;
            border: 2px solid #c7adb5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sound-option.selected .custom-radio {
            border-color: #873b50;
        }

        .sound-option.selected .custom-radio::after {
            content: "";
            width: 10px;
            height: 10px;
            background: #873b50;
            border-radius: 50%;
        }

        .sound-name {
            color: #3d2930;
            font-size: 14px;
            font-weight: 500;
        }

        .btn-suara {
            margin-top: 18px;
            padding: 12px 20px;
            background: #873b50;
            color: white;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 14px;
            transition: .2s;
        }

        .btn-suara:hover {
            background: #541b2b;
        }

        .btn-suara:disabled {
            background: #927b83;
            cursor: default;
        }

        .status-suara {
            margin-top: 10px;
            color: #927b83;
            font-size: 13px;
            line-height: 1.5;
        }

        .card {
            width: 100%;
            background: white;
            padding: 22px;
            border-radius: 15px;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
        }

        .card-heading {
            color: #541b2b;
            font-size: 17px;
            margin-bottom: 5px;
        }

        .notification {
            padding: 22px 5px;
            border-bottom: 1px solid #f1dfe5;
            overflow-wrap: anywhere;
        }

        .notification:last-child {
            border-bottom: none;
        }

        .notification strong {
            color: #873b50;
            font-size: 16px;
        }

        .notification p {
            margin-top: 9px;
            color: #5b454d;
            line-height: 1.6;
            font-size: 14px;
        }

        .notification small {
            display: block;
            margin-top: 10px;
            color: #927b83;
            line-height: 1.5;
            font-size: 12px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .actions button {
            padding: 10px 16px;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: .2s;
            font-size: 13px;
        }

        .btn-matikan {
            background: #dc3545;
        }

        .btn-tunda {
            background: #873b50;
        }

        .actions button:hover {
            opacity: .85;
        }

        .status {
            display: inline-block;
            margin-top: 12px;
            padding: 6px 10px;
            border-radius: 6px;
            background: #e8f5e9;
            color: #287d3c;
            font-size: 12px;
        }

        .success {
            padding: 12px 15px;
            margin-bottom: 20px;
            background: #e8f5e9;
            color: #287d3c;
            border-radius: 8px;
            font-size: 13px;
        }

        .empty {
            color: #927b83;
            text-align: center;
            padding: 40px 20px;
        }

        .empty h3 {
            margin-bottom: 10px;
            color: #873b50;
        }

        @media (max-width: 750px) {
            .main {
                width: 92%;
                margin: 25px auto;
            }
        }

        @media (max-width: 500px) {
            .top-header {
                padding: 15px 13px;
            }

            .header-left {
                gap: 9px;
            }

            .header-title {
                font-size: 17px;
            }

            .btn-kembali {
                width: 36px;
                height: 36px;
                font-size: 23px;
            }

            .btn-menu {
                width: 36px;
                height: 36px;
            }

            .main {
                width: 92%;
                margin: 22px auto;
            }

            .sound-box {
                padding: 17px;
            }

            .sound-box h3 {
                font-size: 16px;
            }

            .sound-list {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .sound-option {
                padding: 12px;
            }

            .btn-suara {
                width: 100%;
            }

            .card {
                padding: 17px;
            }

            .notification {
                padding: 20px 3px;
            }

            .notification strong {
                font-size: 15px;
            }

            .notification p {
                font-size: 13px;
            }

            .actions {
                gap: 8px;
            }

            .actions form {
                flex: 1;
            }

            .actions button {
                width: 100%;
                padding: 10px 8px;
                font-size: 12px;
            }

            .empty {
                padding: 35px 10px;
                font-size: 13px;
            }
        }

        @media (max-width: 360px) {
            .header-title {
                font-size: 15px;
            }

            .header-left {
                gap: 7px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="top-header">

        <div class="header-left">

            <a href="{{ route('dashboard') }}"
               class="btn-kembali"
               title="Kembali"
               aria-label="Kembali">
                <span>&lt;</span>
            </a>

            <h1 class="header-title">
                Notifikasi & Suara Alarm
            </h1>

        </div>

        <div class="menu-settings">

            <button type="button"
                    class="btn-menu"
                    id="btnMenu"
                    aria-label="Buka menu">
                ⋮
            </button>

            <div class="dropdown" id="dropdownMenu">

                <a href="{{ route('notifications.index') }}">
                    Notifikasi & Suara Alarm
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar Akun</button>
                </form>

            </div>

        </div>

    </header>


    <!-- KONTEN UTAMA -->
    <main class="main">

        <!-- PENGATURAN SUARA -->
        <div class="sound-box">

            <h3>Pengaturan Suara Notifikasi</h3>

            <div class="sound-list">

                <label class="sound-option" data-sound="denting">
                    <input type="radio" name="pilihanSuara" value="denting">
                    <span class="custom-radio"></span>
                    <span class="sound-name">Denting</span>
                </label>

                <label class="sound-option" data-sound="digital">
                    <input type="radio" name="pilihanSuara" value="digital">
                    <span class="custom-radio"></span>
                    <span class="sound-name">Digital</span>
                </label>

                <label class="sound-option" data-sound="lembut">
                    <input type="radio" name="pilihanSuara" value="lembut">
                    <span class="custom-radio"></span>
                    <span class="sound-name">Lembut</span>
                </label>

                <label class="sound-option" data-sound="klasik">
                    <input type="radio" name="pilihanSuara" value="klasik">
                    <span class="custom-radio"></span>
                    <span class="sound-name">Alarm Klasik</span>
                </label>

            </div>

            <!-- TOMBOL SUARA -->
            <button id="aktifkanSuara" class="btn-suara">
                Aktifkan Suara Alarm
            </button>

            <p id="statusSuara" class="status-suara">
                Suara alarm belum diaktifkan.
            </p>

            <!-- TOMBOL NOTIFIKASI HP -->
            <button id="aktifkanNotifikasi" class="btn-suara">
                Aktifkan Notifikasi HP
            </button>

            <p id="statusNotifikasi" class="status-suara">
                Memeriksa status notifikasi HP...
            </p>

        </div>


        <!-- DAFTAR NOTIFIKASI -->
        <div class="card">

            <h3 class="card-heading">Daftar Pemberitahuan</h3>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @forelse($notifications as $notification)

                <div class="notification">

                    <strong>{{ $notification->reminder_type }}</strong>

                    <p>{{ $notification->message }}</p>

                    <small>
                        Jadwal:
                        {{ \Carbon\Carbon::parse($notification->scheduled_at)->format('d-m-Y H:i') }}
                    </small>

                    @if($notification->snoozed_until)
                        <small>
                            Ditunda sampai:
                            {{ \Carbon\Carbon::parse($notification->snoozed_until)->format('d-m-Y H:i') }}
                        </small>
                    @endif

                    @if($notification->sent_at)
                        <small>
                            Diproses:
                            {{ \Carbon\Carbon::parse($notification->sent_at)->format('d-m-Y H:i') }}
                        </small>
                    @endif

                    @if($notification->is_read)

                        <span class="status">Dimatikan</span>

                    @else

                        <div class="actions">

                            <form action="{{ route('notifications.matikan', $notification->id) }}"
                                  method="POST">
                                @csrf
                                <button type="submit" class="btn-matikan">
                                    Matikan
                                </button>
                            </form>

                            <form action="{{ route('notifications.tunda', $notification->id) }}"
                                  method="POST">
                                @csrf
                                <button type="submit" class="btn-tunda">
                                    Tunda 5 Menit
                                </button>
                            </form>

                        </div>

                    @endif

                </div>

            @empty

                <div class="empty">
                    <h3>Belum Ada Notifikasi</h3>
                    <p>Pengingat kegiatanmu akan muncul di sini.</p>
                </div>

            @endforelse

        </div>

    </main>


    <!-- AUDIO -->
    <audio id="alarmAudio"
           src="{{ asset('alarm2.mp3') }}"
           preload="auto"
           loop></audio>

    <audio id="previewAudio"
           src="{{ asset('alarm2.mp3') }}"
           preload="auto"></audio>


    <script>

        // =====================================
        // MENU TITIK TIGA
        // =====================================

        const btnMenu = document.getElementById('btnMenu');
        const dropdownMenu = document.getElementById('dropdownMenu');

        btnMenu.addEventListener('click', function (event) {
            event.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });

        document.addEventListener('click', function (event) {

            if (
                !dropdownMenu.contains(event.target) &&
                !btnMenu.contains(event.target)
            ) {
                dropdownMenu.classList.remove('show');
            }

        });


        // =====================================
        // PENGATURAN SUARA
        // =====================================

        let pemeriksaanAlarm = null;

        let suaraAktif =
            localStorage.getItem('meetAlertSoundEnabled') === 'true';

        let alarmSedangBerbunyi = false;
        let generatedAlarmInterval = null;
        let audioContext = null;
        let sedangMemeriksa = false;

        const tombolSuara = document.getElementById('aktifkanSuara');
        const statusSuara = document.getElementById('statusSuara');

        const tombolNotifikasi =
            document.getElementById('aktifkanNotifikasi');

        const statusNotifikasi =
            document.getElementById('statusNotifikasi');

        const alarmAudio = document.getElementById('alarmAudio');
        const previewAudio = document.getElementById('previewAudio');

        const pilihanSuara = document.querySelectorAll('.sound-option');

        let suaraTerpilih =
            localStorage.getItem('meetAlertSoundChoice') || 'klasik';


        // =====================================
        // MEMPERBARUI PILIHAN SUARA
        // =====================================

        function perbaruiPilihan() {

            pilihanSuara.forEach(function (option) {

                const radio = option.querySelector('input');

                if (radio.value === suaraTerpilih) {

                    radio.checked = true;
                    option.classList.add('selected');

                } else {

                    radio.checked = false;
                    option.classList.remove('selected');

                }

            });

        }


        // =====================================
        // MEMPERBARUI STATUS AKTIVASI SUARA
        // =====================================

        function perbaruiStatusAktivasi() {

            if (suaraAktif) {

                tombolSuara.textContent = 'Suara Alarm Aktif';

                statusSuara.textContent =
                    'Pengaturan suara sudah tersimpan di perangkat ini.';

            } else {

                tombolSuara.textContent = 'Aktifkan Suara Alarm';

                statusSuara.textContent =
                    'Suara alarm belum diaktifkan.';

            }

            tombolSuara.disabled = false;

        }

        perbaruiPilihan();
        perbaruiStatusAktivasi();


        // =====================================
        // MENGHENTIKAN PREVIEW
        // =====================================

        function hentikanPreview() {

            previewAudio.pause();
            previewAudio.currentTime = 0;

        }


        // =====================================
        // MENGHENTIKAN ALARM
        // =====================================

        function hentikanAlarm() {

            alarmSedangBerbunyi = false;

            alarmAudio.pause();
            alarmAudio.currentTime = 0;

            if (generatedAlarmInterval) {

                clearInterval(generatedAlarmInterval);
                generatedAlarmInterval = null;

            }

        }


        // =====================================
        // AUDIO CONTEXT
        // =====================================

        function dapatkanAudioContext() {

            if (!audioContext) {

                const AudioContextClass =
                    window.AudioContext || window.webkitAudioContext;

                if (!AudioContextClass) {

                    throw new Error(
                        'Browser tidak mendukung Web Audio API.'
                    );

                }

                audioContext = new AudioContextClass();

            }

            return audioContext;

        }


        // =====================================
        // MEMBUAT NADA SUARA
        // =====================================

        function bunyikanNada(
            frekuensi,
            waktu,
            durasi,
            jenis,
            volume
        ) {

            const context = dapatkanAudioContext();

            if (context.state !== 'running') {
                context.resume();
            }

            const oscillator = context.createOscillator();
            const gain = context.createGain();

            const mulai = context.currentTime + waktu;

            oscillator.type = jenis;

            oscillator.frequency.setValueAtTime(
                frekuensi,
                mulai
            );

            gain.gain.setValueAtTime(0.001, mulai);

            gain.gain.exponentialRampToValueAtTime(
                volume,
                mulai + 0.04
            );

            gain.gain.exponentialRampToValueAtTime(
                0.001,
                mulai + durasi
            );

            oscillator.connect(gain);
            gain.connect(context.destination);

            oscillator.start(mulai);
            oscillator.stop(mulai + durasi + 0.05);

        }


        // =====================================
        // POLA SUARA
        // =====================================

        function putarPolaSuara(jenis) {

            if (jenis === 'denting') {

                bunyikanNada(1046, 0, 0.9, 'sine', 0.20);
                bunyikanNada(1318, 0.05, 0.8, 'sine', 0.10);
                bunyikanNada(1567, 0.65, 0.9, 'sine', 0.17);
                bunyikanNada(1318, 1.15, 0.9, 'sine', 0.12);

            } else if (jenis === 'digital') {

                bunyikanNada(880, 0, 0.25, 'square', 0.09);
                bunyikanNada(1174, 0.35, 0.25, 'square', 0.09);
                bunyikanNada(880, 0.75, 0.25, 'square', 0.09);
                bunyikanNada(1174, 1.1, 0.4, 'square', 0.09);

            } else if (jenis === 'lembut') {

                bunyikanNada(523, 0, 0.9, 'sine', 0.16);
                bunyikanNada(659, 0.4, 0.9, 'sine', 0.13);
                bunyikanNada(784, 0.8, 1.1, 'sine', 0.12);
                bunyikanNada(659, 1.3, 1.0, 'sine', 0.10);

            }

        }


        // =====================================
        // PILIH SUARA DAN LANGSUNG PUTAR
        // =====================================

        pilihanSuara.forEach(function (option) {

            option.addEventListener('click', async function () {

                suaraTerpilih = option.dataset.sound;

                localStorage.setItem(
                    'meetAlertSoundChoice',
                    suaraTerpilih
                );

                perbaruiPilihan();

                hentikanAlarm();
                hentikanPreview();

                try {

                    if (suaraTerpilih === 'klasik') {

                        previewAudio.currentTime = 0;

                        await previewAudio.play();

                    } else {

                        putarPolaSuara(suaraTerpilih);

                    }

                    statusSuara.textContent =
                        'Pilihan suara: ' +
                        option.querySelector('.sound-name').textContent;

                } catch (error) {

                    console.error('Gagal memutar suara:', error);

                    statusSuara.textContent =
                        'Browser belum mengizinkan pemutaran suara.';

                }

            });

        });


        // =====================================
        // ALARM SUARA DIGITAL
        // =====================================

        function mulaiGeneratedAlarm() {

            if (generatedAlarmInterval) return;

            putarPolaSuara(suaraTerpilih);

            generatedAlarmInterval = setInterval(function () {

                putarPolaSuara(suaraTerpilih);

            }, 2200);

        }


        // =====================================
        // MEMULAI ALARM
        // =====================================

        async function mulaiAlarm() {

            if (!suaraAktif || alarmSedangBerbunyi) return;

            alarmSedangBerbunyi = true;

            hentikanPreview();

            try {

                if (suaraTerpilih === 'klasik') {

                    await alarmAudio.play();

                } else {

                    mulaiGeneratedAlarm();

                }

                statusSuara.textContent =
                    'Ada pengingat! Alarm sedang berbunyi.';

            } catch (error) {

                console.error('Gagal memutar alarm:', error);

                alarmSedangBerbunyi = false;

                statusSuara.textContent =
                    'Browser membatasi pemutaran suara. Tekan Aktifkan Suara Alarm untuk mengaktifkan kembali.';

            }

        }


        // =====================================
        // MENERIMA PERINTAH ALARM DARI SERVICE WORKER
        // =====================================

        if ('serviceWorker' in navigator) {

            navigator.serviceWorker.addEventListener('message', async (event) => {

                if (event.data && event.data.type === 'MEETALERT_ALARM') {

                    console.log('MeetAlert menerima perintah alarm dari Service Worker.');

                    if (suaraAktif) {

                        await mulaiAlarm();

                    }

                }

            });

        }


        // =====================================
        // MEMERIKSA PENGINGAT
        // =====================================

        async function periksaAlarm() {

            if (sedangMemeriksa || !suaraAktif) return;

            sedangMemeriksa = true;

            try {

                const response = await fetch(
                    "{{ route('notifications.checkAlarm') }}",
                    {
                        method: 'GET',
                        cache: 'no-store',
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {

                    throw new Error(
                        'Gagal mengambil data alarm.'
                    );

                }

                const notifications = await response.json();

                if (notifications.length > 0) {

                    await mulaiAlarm();

                } else {

                    if (alarmSedangBerbunyi) {
                        hentikanAlarm();
                    }

                    statusSuara.textContent =
                        'Suara alarm aktif. Belum ada pengingat yang perlu dibunyikan.';

                }

            } catch (error) {

                console.error(
                    'Gagal memeriksa alarm:',
                    error
                );

            } finally {

                sedangMemeriksa = false;

            }

        }


        // =====================================
        // PUSH NOTIFICATION MEETALERT
        // =====================================

        const vapidPublicKey =
            @json(config('webpush.vapid.public_key'));


        // =====================================
        // MENGUBAH VAPID PUBLIC KEY
        // =====================================

        function ubahVapidKey(base64String) {

            const padding = '='.repeat(
                (4 - base64String.length % 4) % 4
            );

            const base64 = (base64String + padding)
                .replace(/-/g, '+')
                .replace(/_/g, '/');

            const rawData = window.atob(base64);

            return Uint8Array.from(
                [...rawData].map(char => char.charCodeAt(0))
            );

        }


        // =====================================
        // AKTIFKAN PUSH NOTIFICATION
        // =====================================

        async function aktifkanPushNotification() {

            try {

                if (
                    !('serviceWorker' in navigator) ||
                    !('PushManager' in window)
                ) {

                    return 'Browser belum mendukung push notification.';

                }

                if (!('Notification' in window)) {

                    return 'Browser tidak mendukung notifikasi.';

                }

                if (!vapidPublicKey) {

                    return 'VAPID Public Key belum terbaca.';

                }

                let izin = Notification.permission;

                if (izin === 'default') {

                    izin = await Notification.requestPermission();

                }

                if (izin !== 'granted') {

                    return 'Izin notifikasi belum diberikan.';

                }

                // Daftarkan service worker.
                await navigator.serviceWorker.register(
                    '/service-worker.js'
                );

                // Ambil service worker yang sudah aktif.
                const registration =
                    await navigator.serviceWorker.ready;

                // Ambil subscription yang sudah ada.
                let subscription =
                    await registration.pushManager.getSubscription();

                // Buat subscription hanya jika belum tersedia.
                if (!subscription) {

                    subscription =
                        await registration.pushManager.subscribe({

                            userVisibleOnly: true,

                            applicationServerKey:
                                ubahVapidKey(vapidPublicKey)

                        });

                }

                // Simpan subscription ke database.
                const response = await fetch(
                    "{{ route('push-subscriptions.store') }}",
                    {

                        method: 'POST',

                        credentials: 'same-origin',

                        headers: {

                            'Content-Type': 'application/json',
                            'Accept': 'application/json',

                            'X-CSRF-TOKEN':
                                document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).content

                        },

                        body: JSON.stringify(
                            subscription.toJSON()
                        )

                    }
                );

                if (!response.ok) {

                    const errorText = await response.text();

                    throw new Error(
                        'Gagal menyimpan subscription. HTTP ' +
                        response.status + ': ' + errorText
                    );

                }

                return 'Notifikasi HP berhasil diaktifkan.';

            } catch (error) {

                console.error(
                    'Push notification error:',
                    error
                );

                return 'Notifikasi HP gagal diaktifkan: ' + error.message;

            }

        }


        // =====================================
        // CEK STATUS NOTIFIKASI SAAT HALAMAN DIBUKA
        // =====================================

        async function periksaStatusNotifikasi() {

            try {

                if (
                    !('serviceWorker' in navigator) ||
                    !('PushManager' in window) ||
                    !('Notification' in window)
                ) {

                    tombolNotifikasi.textContent =
                        'Aktifkan Notifikasi HP';

                    statusNotifikasi.textContent =
                        'Browser belum mendukung push notification.';

                    return;

                }

                // Cek izin notifikasi dari perangkat.
                if (Notification.permission !== 'granted') {

                    tombolNotifikasi.textContent =
                        'Aktifkan Notifikasi HP';

                    statusNotifikasi.textContent =
                        'Izin notifikasi belum diberikan.';

                    return;

                }

                // Ambil service worker aktif.
                const registration =
                    await navigator.serviceWorker.ready;

                // Periksa subscription perangkat.
                const subscription =
                    await registration.pushManager.getSubscription();

                if (!subscription) {

                    tombolNotifikasi.textContent =
                        'Aktifkan Notifikasi HP';

                    statusNotifikasi.textContent =
                        'Perangkat belum terdaftar untuk menerima notifikasi.';

                    return;

                }

                // Simpan ulang subscription ke akun yang sedang login.
                const response = await fetch(
                    "{{ route('push-subscriptions.store') }}",
                    {

                        method: 'POST',

                        credentials: 'same-origin',

                        headers: {

                            'Content-Type': 'application/json',
                            'Accept': 'application/json',

                            'X-CSRF-TOKEN':
                                document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).content

                        },

                        body: JSON.stringify(
                            subscription.toJSON()
                        )

                    }
                );

                if (!response.ok) {

                    throw new Error(
                        'Gagal menyimpan subscription. HTTP ' +
                        response.status
                    );

                }

                // Tampilkan status aktif.
                tombolNotifikasi.textContent =
                    'Notifikasi HP Aktif';

                statusNotifikasi.textContent =
                    'Notifikasi HP sudah aktif di perangkat ini.';

            } catch (error) {

                console.error(
                    'Gagal memeriksa status notifikasi:',
                    error
                );

                tombolNotifikasi.textContent =
                    'Aktifkan Notifikasi HP';

                statusNotifikasi.textContent =
                    'Status notifikasi belum dapat diperiksa. Silakan aktifkan kembali.';

            }

        }


        // =====================================
        // TOMBOL AKTIFKAN NOTIFIKASI HP
        // =====================================

        tombolNotifikasi.addEventListener('click', async function () {

            tombolNotifikasi.disabled = true;

            statusNotifikasi.textContent =
                'Sedang mengaktifkan notifikasi HP...';

            try {

                const hasil = await aktifkanPushNotification();

                statusNotifikasi.textContent = hasil;

                if (hasil === 'Notifikasi HP berhasil diaktifkan.') {

                    tombolNotifikasi.textContent =
                        'Notifikasi HP Aktif';

                }

            } catch (error) {

                console.error(
                    'Aktivasi notifikasi gagal:',
                    error
                );

                statusNotifikasi.textContent =
                    'Gagal mengaktifkan notifikasi HP. ' + error.message;

            } finally {

                tombolNotifikasi.disabled = false;

            }

        });


        // =====================================
        // MEMULAI PEMERIKSAAN ALARM
        // =====================================

        function mulaiPemeriksaanAlarm() {

            if (pemeriksaanAlarm) {

                clearInterval(pemeriksaanAlarm);

            }

            periksaAlarm();

            pemeriksaanAlarm = setInterval(function () {

                periksaAlarm();

            }, 3000);

        }


        // =====================================
        // AKTIFKAN SUARA ALARM
        // =====================================

        tombolSuara.addEventListener('click', async function () {

            tombolSuara.disabled = true;

            statusSuara.textContent =
                'Mengaktifkan suara alarm...';

            try {

                // Aktifkan audio melalui interaksi pengguna.
                const context = dapatkanAudioContext();

                if (context.state !== 'running') {

                    await context.resume();

                }

                // Simpan status aktivasi.
                suaraAktif = true;

                localStorage.setItem(
                    'meetAlertSoundEnabled',
                    'true'
                );

                perbaruiStatusAktivasi();

                // Mulai pemeriksaan alarm.
                mulaiPemeriksaanAlarm();

            } catch (error) {

                console.error(
                    'Aktivasi suara gagal:',
                    error
                );

                statusSuara.textContent =
                    'Gagal mengaktifkan suara. Coba tekan kembali.';

            } finally {

                tombolSuara.disabled = false;

            }

        });


        // =====================================
        // PULIHKAN STATUS SAAT HALAMAN DIBUKA
        // =====================================

        if (suaraAktif) {

            perbaruiStatusAktivasi();

            mulaiPemeriksaanAlarm();

        }

        // Cek status notifikasi secara otomatis.
        periksaStatusNotifikasi();

    </script>

</body>
</html>