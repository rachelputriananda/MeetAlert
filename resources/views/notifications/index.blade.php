<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kalender - MeetAlert</title>

    <!-- PWA MeetAlert -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#873b50">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        html, body {
            width: 100%;
            min-height: 100%;
            overflow-x: hidden;
            overflow-y: auto;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            background: #fff5f6;
            color: #3d2930;
            padding-bottom: 100px;
        }

        /* HEADER */
        .top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 17px 5%;
            background: white;
            border-bottom: 1px solid #f1dfe5;
            position: relative;
            z-index: 20;
        }

        .header-title {
            color: #541b2b;
            font-size: 21px;
            font-weight: 600;
        }

        /* MENU TITIK TIGA */
        .settings-wrapper {
            position: relative;
            flex-shrink: 0;
        }

        .settings-btn {
            width: 40px;
            height: 40px;
            border: none;
            background: #fff5f6;
            color: #541b2b;
            border-radius: 50%;
            font-size: 23px;
            cursor: pointer;
        }

        .settings-btn:hover {
            background: #fce8ed;
        }

        .settings-menu {
            display: none;
            position: absolute;
            top: 48px;
            right: 0;
            width: 220px;
            background: white;
            border: 1px solid #f1dfe5;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,.10);
            overflow: hidden;
            z-index: 50;
        }

        .settings-menu.show {
            display: block;
        }

        .settings-menu a,
        .settings-menu button {
            display: block;
            width: 100%;
            padding: 13px 16px;
            color: #541b2b;
            background: white;
            border: none;
            text-align: left;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .settings-menu a:hover,
        .settings-menu button:hover {
            background: #fff5f6;
        }

        .settings-menu form {
            border-top: 1px solid #f1dfe5;
        }

        /* AREA UTAMA */
        .main {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            padding: 25px 38px 110px;
            overflow: visible;
        }

        /* KARTU KALENDER */
        .calendar-card {
            width: 100%;
            background: white;
            border: 1px solid #f1dfe5;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(84, 27, 43, .06);
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
        }

        .calendar-title h2 {
            color: #541b2b;
            font-size: 21px;
            margin-bottom: 5px;
        }

        .calendar-title p {
            color: #927b83;
            font-size: 12px;
        }

        /* AREA KALENDER */
        .calendar-content {
            overflow: hidden;
            max-height: 600px;
            opacity: 1;
            transition: max-height .3s ease, opacity .25s ease;
            touch-action: pan-y;
            user-select: none;
            -webkit-user-select: none;
            cursor: grab;
        }

        .calendar-content.closed {
            max-height: 0;
            opacity: 0;
        }

        .weekdays,
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }

        .weekdays {
            margin-bottom: 10px;
        }

        .weekday {
            text-align: center;
            color: #927b83;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 0;
        }

        .day {
            min-height: 75px;
            border: 1px solid #f5e8ec;
            background: #fffafa;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            cursor: pointer;
            transition: .2s;
            color: #3d2930;
            font-size: 13px;
        }

        .day:hover {
            border-color: #c45d78;
            background: #fff0f3;
        }

        .day.today {
            border: 1px solid #873b50;
            font-weight: 700;
        }

        .day.selected {
            background: #873b50;
            border-color: #873b50;
            color: white;
            font-weight: 700;
        }

        .day-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #c45d78;
        }

        .day.selected .day-dot {
            background: white;
        }

        /* TOMBOL BUKA TUTUP KALENDER */
        .calendar-toggle-row {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 42px;
            margin-top: 8px;
        }

        .toggle-calendar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            padding: 0;
            border: none;
            border-radius: 50%;
            background: #fff5f6;
            color: #873b50;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            transition: background .2s ease, transform .2s ease;
        }

        .toggle-calendar svg {
            display: block;
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .toggle-calendar:hover {
            background: #fce8ed;
        }

        .toggle-calendar:active {
            transform: scale(.95);
        }

        /* AGENDA TANGGAL */
        .selected-agenda {
            margin-top: 18px;
            border-top: 1px solid #f1dfe5;
            padding-top: 18px;
        }

        .selected-agenda h3 {
            color: #541b2b;
            font-size: 17px;
            margin-bottom: 15px;
        }

        .agenda-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .agenda-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 17px;
            background: #fff8fa;
            border: 1px solid #f1dfe5;
            border-radius: 11px;
        }

        .agenda-info h4 {
            color: #541b2b;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .agenda-info p {
            color: #927b83;
            font-size: 12px;
        }

        .agenda-status {
            font-size: 11px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fce8ed;
            color: #873b50;
            white-space: nowrap;
        }

        .agenda-status.completed {
            background: #e7f5eb;
            color: #367849;
        }

        .empty-agenda {
            background: #fff8fa;
            border: 1px dashed #e9c5cf;
            padding: 25px;
            border-radius: 11px;
            text-align: center;
            color: #927b83;
            font-size: 13px;
        }

        /* NAVIGASI BAWAH */
        .bottom-actions {
            position: fixed;
            left: 38px;
            right: 38px;
            bottom: 22px;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navigation-buttons {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 38px;
            padding: 0 15px;
            border: 1px solid #f1dfe5;
            border-radius: 9px;
            background: white;
            color: #873b50;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-btn.active,
        .nav-btn:hover {
            background: #873b50;
            border-color: #873b50;
            color: white;
        }

        /* TOMBOL TAMBAH */
        .add-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            background: #873b50;
            color: white;
            text-decoration: none;
            border-radius: 50%;
            font-size: 28px;
            font-weight: 400;
            line-height: 1;
            box-shadow: 0 4px 12px rgba(84, 27, 43, .16);
            transition: .2s;
        }

        .add-btn span {
            display: block;
            line-height: 1;
            transform: translateY(-2px);
        }

        .add-btn:hover {
            background: #541b2b;
            transform: translateY(-2px);
        }

        /* TABLET */
        @media (max-width: 900px) {
            .main {
                padding: 22px 20px 110px;
            }

            .calendar-card {
                padding: 18px;
            }

            .day {
                min-height: 65px;
            }

            .bottom-actions {
                left: 20px;
                right: 20px;
            }
        }

        /* HANDPHONE */
        @media (max-width: 600px) {
            .top-header {
                padding: 15px 18px;
            }

            .header-title {
                font-size: 19px;
            }

            .main {
                min-height: 100dvh;
                height: auto;
                padding: 18px 12px 100px;
                overflow: visible;
            }

            .calendar-card {
                padding: 15px 10px;
                border-radius: 13px;
            }

            .calendar-header {
                align-items: center;
                margin-bottom: 17px;
            }

            .calendar-title h2 {
                font-size: 18px;
            }

            .calendar-title p {
                font-size: 11px;
            }

            .weekdays,
            .calendar-days {
                gap: 4px;
            }

            .weekday {
                font-size: 10px;
                padding: 6px 0;
            }

            .day {
                min-height: 48px;
                border-radius: 7px;
                font-size: 11px;
                gap: 5px;
            }

            .day-dot {
                width: 5px;
                height: 5px;
            }

            .calendar-toggle-row {
                margin-top: 8px;
                height: 42px;
            }

            .selected-agenda {
                margin-top: 15px;
                padding-top: 15px;
            }

            .selected-agenda h3 {
                font-size: 15px;
            }

            .agenda-item {
                padding: 12px;
                align-items: flex-start;
            }

            .agenda-info h4 {
                font-size: 13px;
            }

            .agenda-info p {
                font-size: 11px;
                line-height: 1.6;
            }

            .agenda-status {
                font-size: 10px;
                padding: 5px 7px;
            }

            .bottom-actions {
                left: 15px;
                right: 15px;
                bottom: 15px;
            }

            .navigation-buttons {
                gap: 7px;
            }

            .nav-btn {
                height: 35px;
                padding: 0 11px;
                font-size: 11px;
            }

            .add-btn {
                width: 43px;
                height: 43px;
                font-size: 25px;
            }
        }

        @media (max-height: 650px) and (max-width: 600px) {
            .calendar-card {
                padding: 10px;
            }

            .calendar-header {
                margin-bottom: 10px;
            }

            .day {
                min-height: 38px;
            }

            .selected-agenda {
                margin-top: 8px;
                padding-top: 8px;
            }

            .selected-agenda h3 {
                margin-bottom: 8px;
            }

            .agenda-list {
                gap: 6px;
            }

            .agenda-item {
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="top-header">
        <h1 class="header-title">Kalender</h1>

        <div class="settings-wrapper">
            <button type="button"
                    class="settings-btn"
                    id="settingsButton"
                    title="Pengaturan"
                    aria-label="Pengaturan">
                ⋮
            </button>

            <div class="settings-menu" id="settingsMenu">
                <a href="{{ route('notifications.index') }}">
                    Notifikasi dan Suara Alarm
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">
                        Keluar Akun
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="main">
        <div class="calendar-card">

            <div class="calendar-header">
                <div class="calendar-title">
                    <h2 id="monthYear"></h2>
                    <p>Pilih tanggal untuk melihat agenda</p>
                </div>
            </div>

            <!-- KALENDER -->
            <div class="calendar-content" id="calendarContent">
                <div class="weekdays">
                    <div class="weekday">Min</div>
                    <div class="weekday">Sen</div>
                    <div class="weekday">Sel</div>
                    <div class="weekday">Rab</div>
                    <div class="weekday">Kam</div>
                    <div class="weekday">Jum</div>
                    <div class="weekday">Sab</div>
                </div>

                <div class="calendar-days" id="calendarDays"></div>
            </div>

            <!-- TOMBOL NAIK TURUN -->
            <div class="calendar-toggle-row">
                <button type="button"
                        class="toggle-calendar"
                        id="toggleCalendar"
                        aria-label="Tutup kalender"
                        title="Tutup kalender">

                    <svg id="toggleArrow"
                         viewBox="0 0 24 24"
                         width="18"
                         height="18"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2.5"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M6 15L12 9L18 15"/>
                    </svg>

                </button>
            </div>

            <!-- AGENDA TANGGAL -->
            <div class="selected-agenda">
                <h3 id="selectedDateTitle">Agenda Hari Ini</h3>
                <div class="agenda-list" id="agendaList"></div>
            </div>

        </div>
    </main>

    <!-- NAVIGASI BAWAH DAN TOMBOL TAMBAH -->
    <div class="bottom-actions">
        <div class="navigation-buttons">
            <a href="{{ route('dashboard') }}" class="nav-btn active">
                ▦ Kalender
            </a>

            <a href="{{ route('meetings.index') }}" class="nav-btn">
                ☷ Daftar Kegiatan
            </a>
        </div>

        <a href="{{ route('meetings.create') }}"
           class="add-btn"
           title="Tambah agenda"
           aria-label="Tambah agenda">
            <span>+</span>
        </a>
    </div>

    <!-- AUDIO ALARM -->
    <audio id="alarmAudio"
           src="{{ asset('alarm2.mp3') }}"
           preload="auto"
           loop></audio>

    <script>
        // DATA AGENDA DARI DATABASE
        const meetings = @json($meetings);

        const monthNames = [
            'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'
        ];

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        let currentMonth = new Date(
            today.getFullYear(),
            today.getMonth(),
            1
        );

        let selectedDate = new Date(today);

        const calendarDays = document.getElementById('calendarDays');
        const monthYear = document.getElementById('monthYear');
        const agendaList = document.getElementById('agendaList');
        const selectedDateTitle = document.getElementById('selectedDateTitle');
        const calendarContent = document.getElementById('calendarContent');

        // FORMAT TANGGAL
        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');

            return `${year}-${month}-${day}`;
        }

        // MENCARI AGENDA PADA TANGGAL
        function getMeetingsForDate(date) {
            const selected = formatDate(date);

            return meetings.filter(meeting => {
                const startDate = meeting.meeting_date;
                const repeatType = meeting.repeat_type || 'sekali';

                if (!startDate || selected < startDate) {
                    return false;
                }

                if (repeatType === 'sekali') {
                    return selected === startDate;
                }

                const start = new Date(startDate + 'T00:00:00');
                const current = new Date(selected + 'T00:00:00');

                const difference = Math.round(
                    (current - start) / (1000 * 60 * 60 * 24)
                );

                if (repeatType === 'harian') {
                    return true;
                }

                if (repeatType === 'mingguan') {
                    return difference % 7 === 0;
                }

                return selected === startDate;
            });
        }

        // MENAMPILKAN KALENDER
        function renderCalendar() {
            calendarDays.innerHTML = '';

            const year = currentMonth.getFullYear();
            const month = currentMonth.getMonth();

            monthYear.textContent =
                `${monthNames[month]} ${year}`;

            const firstDay = new Date(year, month, 1).getDay();
            const totalDays = new Date(year, month + 1, 0).getDate();

            // KOTAK KOSONG SEBELUM TANGGAL 1
            for (let i = 0; i < firstDay; i++) {
                const empty = document.createElement('div');
                calendarDays.appendChild(empty);
            }

            // MEMBUAT TANGGAL
            for (let day = 1; day <= totalDays; day++) {
                const date = new Date(year, month, day);
                const dateString = formatDate(date);

                const dayButton = document.createElement('button');
                dayButton.type = 'button';
                dayButton.className = 'day';
                dayButton.textContent = day;

                if (dateString === formatDate(today)) {
                    dayButton.classList.add('today');
                }

                if (dateString === formatDate(selectedDate)) {
                    dayButton.classList.add('selected');
                }

                // TANDA JIKA ADA AGENDA
                const dayMeetings = getMeetingsForDate(date);

                if (dayMeetings.length > 0) {
                    const dot = document.createElement('span');
                    dot.className = 'day-dot';
                    dayButton.appendChild(dot);
                }

                // PILIH TANGGAL
                dayButton.addEventListener('click', function () {
                    selectedDate = date;
                    renderCalendar();
                    renderSelectedAgenda();
                });

                calendarDays.appendChild(dayButton);
            }

            renderSelectedAgenda();
        }

        // MENAMPILKAN AGENDA TANGGAL YANG DIPILIH
        function renderSelectedAgenda() {
            const dayMeetings = getMeetingsForDate(selectedDate);

            selectedDateTitle.textContent =
                `Agenda ${selectedDate.getDate()} ${monthNames[selectedDate.getMonth()]} ${selectedDate.getFullYear()}`;

            agendaList.innerHTML = '';

            if (dayMeetings.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'empty-agenda';
                empty.textContent =
                    'Belum ada agenda pada tanggal ini.';

                agendaList.appendChild(empty);
                return;
            }

            dayMeetings.forEach(meeting => {
                const item = document.createElement('div');
                item.className = 'agenda-item';

                const info = document.createElement('div');
                info.className = 'agenda-info';

                const title = document.createElement('h4');
                title.textContent = meeting.title;

                const time = document.createElement('p');

                time.textContent = meeting.start_time
                    ? `Pukul ${meeting.start_time.substring(0, 5)}`
                    : 'Waktu belum ditentukan';

                info.appendChild(title);
                info.appendChild(time);

                const status = document.createElement('span');
                status.className = 'agenda-status';

                if (meeting.status === 'completed') {
                    status.classList.add('completed');
                    status.textContent = 'Selesai';
                } else {
                    status.textContent = 'Terjadwal';
                }

                item.appendChild(info);
                item.appendChild(status);

                agendaList.appendChild(item);
            });
        }

        // PINDAH BULAN
        function changeMonth(direction) {
            currentMonth = new Date(
                currentMonth.getFullYear(),
                currentMonth.getMonth() + direction,
                1
            );

            renderCalendar();
        }

        // GESER DENGAN LAYAR SENTUH, TOUCHPAD, DAN MOUSE
        let startX = 0;
        let startY = 0;
        let isDragging = false;
        let wheelLocked = false;

        calendarContent.addEventListener('pointerdown', function(event) {
            if (calendarContent.classList.contains('closed')) return;

            if (event.pointerType === 'mouse' && event.button !== 0) return;

            isDragging = true;
            startX = event.clientX;
            startY = event.clientY;
        });

        window.addEventListener('pointerup', function(event) {
            if (!isDragging) return;

            isDragging = false;

            const differenceX = event.clientX - startX;
            const differenceY = event.clientY - startY;

            if (
                Math.abs(differenceX) > 40 &&
                Math.abs(differenceX) > Math.abs(differenceY)
            ) {
                if (differenceX < 0) {
                    changeMonth(1);
                } else {
                    changeMonth(-1);
                }
            }
        });

        window.addEventListener('pointercancel', function() {
            isDragging = false;
        });

        // GESER HORIZONTAL DENGAN TOUCHPAD
        calendarContent.addEventListener('wheel', function(event) {
            if (calendarContent.classList.contains('closed')) return;

            if (Math.abs(event.deltaX) < 15) return;
            if (Math.abs(event.deltaX) < Math.abs(event.deltaY)) return;
            if (wheelLocked) return;

            wheelLocked = true;

            if (event.deltaX > 0) {
                changeMonth(1);
            } else {
                changeMonth(-1);
            }

            setTimeout(function() {
                wheelLocked = false;
            }, 600);

        }, { passive: true });

        // BUKA DAN TUTUP KALENDER
        const toggleButton = document.getElementById('toggleCalendar');
        const toggleArrow = document.getElementById('toggleArrow');

        toggleButton.addEventListener('click', function () {
            const isClosed = calendarContent.classList.toggle('closed');

            if (isClosed) {
                toggleArrow.innerHTML = '<path d="M6 9L12 15L18 9"/>';
                toggleButton.setAttribute('aria-label', 'Buka kalender');
                toggleButton.setAttribute('title', 'Buka kalender');
            } else {
                toggleArrow.innerHTML = '<path d="M6 15L12 9L18 15"/>';
                toggleButton.setAttribute('aria-label', 'Tutup kalender');
                toggleButton.setAttribute('title', 'Tutup kalender');
            }
        });

        // MENU TITIK TIGA
        const settingsButton =
            document.getElementById('settingsButton');

        const settingsMenu =
            document.getElementById('settingsMenu');

        settingsButton.addEventListener('click', function (event) {
            event.stopPropagation();
            settingsMenu.classList.toggle('show');
        });

        document.addEventListener('click', function (event) {
            if (
                !settingsMenu.contains(event.target) &&
                !settingsButton.contains(event.target)
            ) {
                settingsMenu.classList.remove('show');
            }
        });


        // =====================================
        // PEMERIKSAAN ALARM MEETALERT
        // =====================================

        let suaraAktif =
            localStorage.getItem('meetAlertSoundEnabled') === 'true';

        let suaraTerpilih =
            localStorage.getItem('meetAlertSoundChoice') || 'klasik';

        let alarmSedangBerbunyi = false;
        let pemeriksaanAlarm = null;
        let generatedAlarmInterval = null;
        let audioContext = null;
        let sedangMemeriksa = false;

        const alarmAudio = document.getElementById('alarmAudio');


        // AUDIO CONTEXT
        function dapatkanAudioContext() {
            if (!audioContext) {
                const AudioContextClass =
                    window.AudioContext || window.webkitAudioContext;

                if (!AudioContextClass) {
                    throw new Error('Browser tidak mendukung Web Audio API.');
                }

                audioContext = new AudioContextClass();
            }

            return audioContext;
        }


        // MEMBUAT NADA SUARA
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


        // POLA SUARA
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


        // MEMULAI SUARA DIGITAL
        function mulaiGeneratedAlarm() {
            if (generatedAlarmInterval) return;

            putarPolaSuara(suaraTerpilih);

            generatedAlarmInterval = setInterval(function () {
                putarPolaSuara(suaraTerpilih);
            }, 2200);
        }


        // MEMULAI ALARM
        async function mulaiAlarm() {
            if (!suaraAktif || alarmSedangBerbunyi) return;

            alarmSedangBerbunyi = true;

            suaraTerpilih =
                localStorage.getItem('meetAlertSoundChoice') || 'klasik';

            try {
                if (suaraTerpilih === 'klasik') {
                    await alarmAudio.play();
                } else {
                    mulaiGeneratedAlarm();
                }

                console.log('MeetAlert: Alarm sedang berbunyi.');

            } catch (error) {
                alarmSedangBerbunyi = false;

                console.error(
                    'Gagal memutar alarm:',
                    error
                );
            }
        }


        // MENGHENTIKAN ALARM
        function hentikanAlarm() {
            alarmSedangBerbunyi = false;

            alarmAudio.pause();
            alarmAudio.currentTime = 0;

            if (generatedAlarmInterval) {
                clearInterval(generatedAlarmInterval);
                generatedAlarmInterval = null;
            }
        }


        // MEMERIKSA PENGINGAT DARI SERVER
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
                    throw new Error('Gagal mengambil data alarm.');
                }

                const notifications = await response.json();

                if (notifications.length > 0) {
                    await mulaiAlarm();
                } else {
                    if (alarmSedangBerbunyi) {
                        hentikanAlarm();
                    }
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


        // MEMULAI PEMERIKSAAN SETIAP 3 DETIK
        function mulaiPemeriksaanAlarm() {
            if (pemeriksaanAlarm) {
                clearInterval(pemeriksaanAlarm);
            }

            periksaAlarm();

            pemeriksaanAlarm = setInterval(function () {
                periksaAlarm();
            }, 3000);
        }


        // MENERIMA PESAN DARI SERVICE WORKER
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.addEventListener('message', async function(event) {
                if (
                    event.data &&
                    event.data.type === 'MEETALERT_ALARM'
                ) {
                    console.log(
                        'MeetAlert menerima perintah alarm dari Service Worker.'
                    );

                    await periksaAlarm();
                }
            });
        }


        // PERIKSA KETIKA KEMBALI KE HALAMAN
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                periksaAlarm();
            }
        });


        // AKTIFKAN OTOMATIS JIKA SUDAH PERNAH DIAKTIFKAN
        if (suaraAktif) {
            mulaiPemeriksaanAlarm();
        }


        // TAMPILKAN KALENDER
        renderCalendar();
    </script>

    <!-- REGISTRASI SERVICE WORKER PWA -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(function (registration) {
                        console.log(
                            'MeetAlert PWA berhasil didaftarkan:',
                            registration
                        );
                    })
                    .catch(function (error) {
                        console.log(
                            'Pendaftaran PWA gagal:',
                            error
                        );
                    });
            });
        }
    </script>

</body>
</html>
