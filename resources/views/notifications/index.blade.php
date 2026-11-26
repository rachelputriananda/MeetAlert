<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - MeetAlert</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #26334d;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #14213d;
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #aab6cc;
            font-size: 12px;
            margin-bottom: 40px;
        }

        .menu {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px;
            border-radius: 9px;
            margin-bottom: 10px;
        }

        .menu.active, .menu:hover {
            background: #263b61;
            color: white;
        }

        .logout button {
            display: block;
            width: 100%;
            color: #cbd5e1;
            background: transparent;
            border: none;
            text-align: left;
            padding: 14px;
            cursor: pointer;
            font-size: 15px;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #14213d;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .header p {
            color: #7b879c;
        }

        .btn-suara {
            margin-top: 15px;
            padding: 10px 18px;
            background: #244b85;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .btn-suara:hover {
            background: #14213d;
        }

        .btn-suara:disabled {
            background: #64748b;
            cursor: default;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
        }

        .notification {
            padding: 20px 10px;
            border-bottom: 1px solid #edf0f5;
        }

        .notification:last-child {
            border-bottom: none;
        }

        .notification strong {
            color: #244b85;
            font-size: 16px;
        }

        .notification p {
            margin-top: 8px;
            color: #475569;
        }

        .notification small {
            display: block;
            margin-top: 10px;
            color: #94a3b8;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .actions button {
            padding: 9px 15px;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-matikan {
            background: #dc3545;
        }

        .btn-tunda {
            background: #244b85;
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
        }

        .empty {
            color: #8792a5;
            text-align: center;
            padding: 40px 20px;
        }

        .empty h3 {
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="logo">MeetAlert</div>
    <div class="subtitle">Smart Reminder System</div>

    <a href="{{ route('dashboard') }}" class="menu">
        Dashboard
    </a>

    <a href="{{ route('meetings.index') }}" class="menu">
        Agenda Pengingat
    </a>

    <a href="{{ route('notifications.index') }}" class="menu active">
        Notifikasi
    </a>

    <form method="POST" action="{{ route('logout') }}" class="logout">
        @csrf
        <button type="submit">Keluar</button>
    </form>

</div>

<div class="main">

    <div class="header">
        <h1>Notifikasi Pengingat</h1>
        <p>Daftar pemberitahuan dari agenda dan kegiatanmu.</p>

        <button id="aktifkanSuara" class="btn-suara">
            🔔 Aktifkan Suara Alarm
        </button>

        <p id="statusSuara" style="margin-top: 10px; color: #64748b;">
            Suara alarm belum diaktifkan.
        </p>
    </div>

    <div class="card">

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

                        <form action="{{ route('notifications.matikan', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-matikan">
                                Matikan
                            </button>
                        </form>

                        <form action="{{ route('notifications.tunda', $notification->id) }}" method="POST">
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
                <h3>🔔 Belum Ada Notifikasi</h3>
                <p>Pengingat kegiatanmu akan muncul di sini.</p>
            </div>

        @endforelse

    </div>

</div>

<!-- File suara alarm MP3 -->
<audio id="alarmAudio" src="{{ asset('alarm2.mp3') }}" preload="auto" loop></audio>

<script>
    let pemeriksaanAlarm = null;
    let suaraAktif = false;

    const tombolSuara = document.getElementById('aktifkanSuara');
    const statusSuara = document.getElementById('statusSuara');
    const alarmAudio = document.getElementById('alarmAudio');

    // Memulai suara alarm MP3
    async function mulaiAlarm() {
        if (!suaraAktif || !alarmAudio.paused) return;

        try {
            await alarmAudio.play();

            statusSuara.textContent =
                '🔔 Ada pengingat! Alarm sedang berbunyi.';

        } catch (error) {
            console.error('Gagal memutar suara alarm:', error);

            statusSuara.textContent =
                'Gagal memutar alarm. Periksa file alarm2.mp3.';
        }
    }

    // Menghentikan suara alarm MP3
    function hentikanAlarm() {
        alarmAudio.pause();
        alarmAudio.currentTime = 0;
    }

    // Memeriksa apakah ada pengingat yang waktunya tiba
    async function periksaAlarm() {
        try {
            const response = await fetch(
                "{{ route('notifications.checkAlarm') }}"
            );

            if (!response.ok) return;

            const notifications = await response.json();

            if (notifications.length > 0) {
                await mulaiAlarm();
            } else {
                hentikanAlarm();

                statusSuara.textContent =
                    'Tidak ada pengingat yang perlu dibunyikan.';
            }

        } catch (error) {
            console.error('Gagal memeriksa alarm:', error);
        }
    }

    // Mengaktifkan suara setelah tombol diklik
    tombolSuara.addEventListener('click', async function () {
        suaraAktif = true;

        tombolSuara.disabled = true;
        tombolSuara.textContent = '✓ Suara Alarm Aktif';

        statusSuara.textContent =
            'Suara alarm berhasil diaktifkan.';

        await periksaAlarm();

        pemeriksaanAlarm = setInterval(periksaAlarm, 3000);
    });
</script>

</body>
</html>
