<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do - MeetAlert</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        html, body {
            min-height: 100%;
        }

        body {
            background: #fff5f6;
            color: #3d2930;
        }

        /* HEADER */
        .top-header {
            width: 100%;
            height: 75px;
            padding: 0 38px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            color: #541b2b;
            font-size: 25px;
            font-weight: 700;
        }

        .settings-wrapper {
            position: relative;
        }

        .settings-btn {
            width: 38px;
            height: 38px;
            border: 1px solid #f1dfe5;
            background: white;
            color: #873b50;
            border-radius: 10px;
            font-size: 23px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .settings-btn:hover {
            background: #873b50;
            color: white;
        }

        /* MENU PENGATURAN */
        .settings-menu {
            display: none;
            position: absolute;
            top: 46px;
            right: 0;
            width: 200px;
            background: white;
            border: 1px solid #f1dfe5;
            border-radius: 11px;
            box-shadow: 0 5px 20px rgba(84, 27, 43, .12);
            padding: 7px;
            z-index: 50;
        }

        .settings-menu.show {
            display: block;
        }

        .settings-menu a,
        .settings-menu button {
            display: block;
            width: 100%;
            padding: 11px 12px;
            color: #541b2b;
            background: transparent;
            border: none;
            border-radius: 7px;
            text-align: left;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
        }

        .settings-menu a:hover,
        .settings-menu button:hover {
            background: #fff0f3;
        }

        .settings-menu form {
            border-top: 1px solid #f1dfe5;
            margin-top: 5px;
            padding-top: 5px;
        }

        /* MAIN */
        .main {
            padding: 5px 38px 100px;
            max-width: 1500px;
            margin: auto;
        }

        /* PESAN */
        .success {
            background: #eaf7ee;
            color: #247442;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .error {
            background: #fde8e8;
            color: #c0392b;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        /* FILTER PILL */
        .filter-card {
            background: transparent;
            padding: 0;
            border: none;
            box-shadow: none;
            border-radius: 0;
            margin-bottom: 25px;
        }

        .filter-list {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-btn {
            border: 1px solid #f1dfe5;
            background: white;
            color: #927b83;
            padding: 9px 20px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            white-space: nowrap;
        }

        .filter-btn:hover {
            background: #fff0f3;
            color: #873b50;
            border-color: #e8c4ce;
        }

        .filter-btn.active {
            color: white;
            background: #873b50;
            border-color: #873b50;
        }

        /* JUDUL DAFTAR */
        .agenda-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .agenda-heading h3 {
            color: #541b2b;
            font-size: 17px;
        }

        .agenda-total {
            color: #927b83;
            font-size: 12px;
        }

        /* CARD AGENDA */
        .agenda-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .agenda-card {
            background: white;
            border: 1px solid #f1dfe5;
            border-radius: 14px;
            padding: 19px;
            box-shadow: 0 4px 18px rgba(84, 27, 43, .05);
            transition: .2s;
            min-width: 0;
            cursor: pointer;
        }

        .agenda-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(84, 27, 43, .09);
        }

        .agenda-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 15px;
        }

        .agenda-title {
            color: #541b2b;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-progress {
            background: #fff0d9;
            color: #a66a12;
        }

        .status-overdue {
            background: #fde8e8;
            color: #c0392b;
        }

        .status-today {
            background: #fce6ed;
            color: #a43f60;
        }

        .status-completed {
            background: #eaf7ee;
            color: #247442;
        }

        /* INFORMASI AGENDA */
        .agenda-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 16px;
        }

        .info-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #725c64;
            font-size: 12px;
            line-height: 1.5;
        }

        .info-icon {
            width: 18px;
            flex-shrink: 0;
            color: #873b50;
            font-size: 14px;
        }

        .info-text {
            overflow-wrap: anywhere;
        }

        .agenda-note {
            color: #927b83;
            font-size: 12px;
            line-height: 1.6;
            background: #fff8f9;
            padding: 11px 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        /* TOMBOL AKSI IKON */
        .agenda-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            border-top: 1px solid #f1e5e9;
            padding-top: 14px;
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            text-decoration: none;
            border: none;
            border-radius: 9px;
            font-size: 17px;
            cursor: pointer;
            transition: .2s;
        }

        .edit-btn {
            background: #fff0d9;
            color: #a66a12;
        }

        .delete-btn {
            background: #fde8e8;
            color: #c0392b;
        }

        .complete-btn {
            background: #eaf7ee;
            color: #247442;
        }

        .action-btn:hover {
            filter: brightness(.94);
            transform: translateY(-2px);
        }

        .action-form {
            display: inline-flex;
        }

        /* MODAL DETAIL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(61, 41, 48, .45);
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-content {
            background: white;
            width: 100%;
            max-width: 480px;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, .15);
            animation: modalMuncul .2s ease;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes modalMuncul {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .modal-header h3 {
            color: #541b2b;
            font-size: 19px;
        }

        .modal-close {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 8px;
            background: #fff0f3;
            color: #873b50;
            font-size: 21px;
            cursor: pointer;
        }

        .modal-title {
            color: #541b2b;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 15px;
            overflow-wrap: anywhere;
        }

        .modal-info {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .modal-row {
            display: flex;
            gap: 10px;
            color: #725c64;
            font-size: 13px;
            line-height: 1.5;
        }

        .modal-row strong {
            color: #541b2b;
            min-width: 105px;
        }

        .modal-note {
            background: #fff8f9;
            border-radius: 9px;
            padding: 12px;
            color: #725c64;
            font-size: 13px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        /* KOSONG */
        .empty {
            grid-column: 1 / -1;
            background: white;
            border: 1px solid #f1dfe5;
            border-radius: 14px;
            padding: 35px 20px;
            text-align: center;
            color: #a18d94;
            font-size: 13px;
            line-height: 1.7;
        }

        .empty-icon {
            font-size: 30px;
            margin-bottom: 10px;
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
            gap: 6px;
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

        .add-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            background: #873b50;
            color: white;
            text-decoration: none;
            border-radius: 50%;
            font-size: 26px;
            line-height: 1;
            box-shadow: 0 4px 12px rgba(84, 27, 43, .16);
            transition: .2s;
        }

        .add-btn:hover {
            background: #541b2b;
            transform: translateY(-2px);
        }

        /* TABLET */
        @media (max-width: 900px) {
            .top-header {
                padding: 0 20px;
            }

            .main {
                padding: 5px 20px 100px;
            }

            .agenda-list {
                grid-template-columns: 1fr;
            }

            .bottom-actions {
                left: 20px;
                right: 20px;
            }
        }

        /* HP */
        @media (max-width: 600px) {
            .top-header {
                height: 60px;
                padding: 0 15px;
            }

            .logo {
                font-size: 22px;
            }

            .settings-btn {
                width: 34px;
                height: 34px;
            }

            .main {
                padding: 5px 12px 85px;
            }

            .filter-card {
                margin-bottom: 18px;
            }

            .filter-list {
                gap: 10px;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding-bottom: 3px;
            }

            .filter-btn {
                padding: 8px 16px;
                font-size: 12px;
            }

            .agenda-list {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .agenda-card {
                padding: 15px 13px;
            }

            .agenda-title {
                font-size: 15px;
            }

            .agenda-heading h3 {
                font-size: 15px;
            }

            .agenda-actions {
                gap: 7px;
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
                width: 39px;
                height: 39px;
                font-size: 24px;
            }

            .modal-content {
                padding: 19px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header class="top-header">

        <div class="logo">MeetAlert</div>

        <!-- PENGATURAN -->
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
                    Notifikasi & Suara Alarm
                </a>

                <a href="{{ route('google.redirect') }}">
                    Hubungkan Google Calendar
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

    <!-- MAIN -->
    <main class="main">

        <!-- PESAN -->
        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        <!-- FILTER KATEGORI -->
        <div class="filter-card">

            <div class="filter-list">

                <button type="button"
                        class="filter-btn active"
                        data-filter="all">
                    Semua
                </button>

                <button type="button"
                        class="filter-btn"
                        data-filter="today">
                    Hari Ini
                </button>

                <button type="button"
                        class="filter-btn"
                        data-filter="7days">
                    7 Hari
                </button>

            </div>

        </div>

        <!-- DAFTAR AGENDA -->
        <div class="agenda-heading">

            <h3>Daftar Agenda</h3>

            <span class="agenda-total" id="agenda-total">
                {{ $meetings->count() }} agenda
            </span>

        </div>

        <div class="agenda-list" id="agenda-list">

            @forelse($meetings as $meeting)

                <div class="agenda-card"
                     data-status="{{ $meeting->display_status }}"
                     data-date="{{ \Carbon\Carbon::parse($meeting->meeting_date)->format('Y-m-d') }}"
                     data-title="{{ $meeting->title }}"
                     data-time="{{ \Carbon\Carbon::parse($meeting->start_time)->format('H:i') }}"
                     data-repeat="{{ $meeting->repeat_type }}"
                     data-reminder="{{ $meeting->reminder_before_minutes }}"
                     data-agenda="{{ $meeting->agenda }}">

                    <div class="agenda-top">

                        <div class="agenda-title">
                            {{ $meeting->title }}
                        </div>

                        @if($meeting->display_status === 'completed')

                            <span class="status status-completed">
                                Selesai
                            </span>

                        @elseif($meeting->display_status === 'overdue')

                            <span class="status status-overdue">
                                Terlambat
                            </span>

                        @elseif($meeting->display_status === 'today')

                            <span class="status status-today">
                                Hari Ini
                            </span>

                        @else

                            <span class="status status-progress">
                                Sedang Berlangsung
                            </span>

                        @endif

                    </div>

                    <!-- INFORMASI AGENDA -->
                    <div class="agenda-info">

                        <div class="info-row">
                            <span class="info-icon">▣</span>

                            <span class="info-text">
                                {{ \Carbon\Carbon::parse($meeting->meeting_date)->format('d M Y') }}
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-icon">◷</span>

                            <span class="info-text">
                                {{ \Carbon\Carbon::parse($meeting->start_time)->format('H:i') }} WIB
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-icon">↻</span>

                            <span class="info-text">
                                @switch($meeting->repeat_type)
                                    @case('sekali')
                                        Sekali
                                        @break
                                    @case('harian')
                                        Harian
                                        @break
                                    @case('mingguan')
                                        Mingguan
                                        @break
                                    @default
                                        -
                                @endswitch
                            </span>
                        </div>

                        <div class="info-row">
                            <span class="info-icon">♧</span>

                            <span class="info-text">
                                @switch((int) $meeting->reminder_before_minutes)
                                    @case(0)
                                        Pengingat tepat waktu
                                        @break
                                    @case(10)
                                        10 menit sebelum
                                        @break
                                    @case(60)
                                        1 jam sebelum
                                        @break
                                    @case(1440)
                                        1 hari sebelum
                                        @break
                                    @case(2880)
                                        2 hari sebelum
                                        @break
                                    @default
                                        -
                                @endswitch
                            </span>
                        </div>

                    </div>

                    <!-- CATATAN -->
                    @if($meeting->agenda)
                        <div class="agenda-note">
                            {{ $meeting->agenda }}
                        </div>
                    @endif

                    <!-- TOMBOL AKSI IKON -->
                    <div class="agenda-actions">

                        <!-- EDIT -->
                        <a href="{{ route('meetings.edit', $meeting->id) }}"
                           class="action-btn edit-btn"
                           title="Edit"
                           aria-label="Edit"
                           onclick="event.stopPropagation()">
                            ✎
                        </a>

                        <!-- TANDAI SELESAI -->
                        @if($meeting->display_status !== 'completed')

                            <form action="{{ route('meetings.complete', $meeting->id) }}"
                                  method="POST"
                                  class="action-form"
                                  onsubmit="event.stopPropagation(); return confirm('Tandai agenda ini sebagai selesai?')"
                                  onclick="event.stopPropagation()">

                                @csrf

                                <button type="submit"
                                        class="action-btn complete-btn"
                                        title="Tandai Selesai"
                                        aria-label="Tandai Selesai">
                                    ✓
                                </button>

                            </form>

                        @endif

                        <!-- HAPUS -->
                        <form action="{{ route('meetings.destroy', $meeting->id) }}"
                              method="POST"
                              class="action-form"
                              onsubmit="event.stopPropagation(); return confirm('Yakin ingin menghapus agenda ini?')"
                              onclick="event.stopPropagation()">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="action-btn delete-btn"
                                    title="Hapus"
                                    aria-label="Hapus">
                                🗑
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="empty" id="empty-all">
                    <div class="empty-icon">▣</div>
                    Belum ada agenda.<br>
                    Silakan tambahkan agenda baru.
                </div>

            @endforelse

            <div class="empty" id="empty-filter" style="display:none;">
                <div class="empty-icon">▣</div>
                Tidak ada agenda pada kategori ini.
            </div>

        </div>

    </main>

    <!-- MODAL DETAIL REMINDER -->
    <div class="modal-overlay" id="detailModal">

        <div class="modal-content">

            <div class="modal-header">

                <h3>Detail Reminder</h3>

                <button type="button"
                        class="modal-close"
                        id="closeModal">
                    ×
                </button>

            </div>

            <div class="modal-title" id="modalTitle"></div>

            <div class="modal-info">

                <div class="modal-row">
                    <strong>Status</strong>
                    <span id="modalStatus"></span>
                </div>

                <div class="modal-row">
                    <strong>Tanggal</strong>
                    <span id="modalDate"></span>
                </div>

                <div class="modal-row">
                    <strong>Waktu</strong>
                    <span id="modalTime"></span>
                </div>

                <div class="modal-row">
                    <strong>Pengulangan</strong>
                    <span id="modalRepeat"></span>
                </div>

                <div class="modal-row">
                    <strong>Pengingat</strong>
                    <span id="modalReminder"></span>
                </div>

                <div>
                    <strong style="color:#541b2b; font-size:13px;">
                        Catatan Agenda
                    </strong>

                    <div class="modal-note"
                         id="modalNote"
                         style="margin-top:8px;">
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- NAVIGASI BAWAH -->
    <div class="bottom-actions">

        <div class="navigation-buttons">

            <a href="{{ route('dashboard') }}"
               class="nav-btn">
                ▦ Kalender
            </a>

            <a href="{{ route('meetings.index') }}"
               class="nav-btn active">
                ☷ To-Do
            </a>

        </div>

        <a href="{{ route('meetings.create') }}"
           class="add-btn"
           title="Tambah agenda"
           aria-label="Tambah agenda">
            +
        </a>

    </div>

    <script>

        // DATA FILTER
        const filterButtons = document.querySelectorAll('.filter-btn');
        const agendaCards = document.querySelectorAll('.agenda-card');

        const totalText = document.getElementById('agenda-total');
        const emptyFilter = document.getElementById('empty-filter');
        const emptyAll = document.getElementById('empty-all');

        // FILTER AGENDA
        function filterAgenda(filter) {

            let jumlahTampil = 0;

            const sekarang = new Date();

            const hariIni = new Date(
                sekarang.getFullYear(),
                sekarang.getMonth(),
                sekarang.getDate()
            );

            agendaCards.forEach(card => {

                const tanggal = card.dataset.date.split('-');

                const tanggalAgenda = new Date(
                    Number(tanggal[0]),
                    Number(tanggal[1]) - 1,
                    Number(tanggal[2])
                );

                const selisihHari = Math.round(
                    (tanggalAgenda - hariIni) / (1000 * 60 * 60 * 24)
                );

                let tampil = false;

                if (filter === 'all') {
                    tampil = true;
                }

                else if (filter === 'today') {
                    tampil = selisihHari === 0;
                }

                else if (filter === '7days') {
                    tampil = selisihHari >= 0 && selisihHari < 7;
                }

                card.style.display = tampil ? '' : 'none';

                if (tampil) {
                    jumlahTampil++;
                }

            });

            totalText.textContent = jumlahTampil + ' agenda';

            if (emptyFilter) {
                emptyFilter.style.display =
                    jumlahTampil === 0 && agendaCards.length > 0
                        ? 'block'
                        : 'none';
            }

            if (emptyAll) {
                emptyAll.style.display =
                    agendaCards.length === 0
                        ? 'block'
                        : 'none';
            }
        }

        // KLIK FILTER
        filterButtons.forEach(button => {

            button.addEventListener('click', function() {

                filterButtons.forEach(btn => {
                    btn.classList.remove('active');
                });

                this.classList.add('active');

                filterAgenda(this.dataset.filter);

            });

        });

        // MODAL DETAIL REMINDER
        const detailModal = document.getElementById('detailModal');
        const closeModal = document.getElementById('closeModal');

        const namaPengulangan = {
            sekali: 'Sekali',
            harian: 'Harian',
            mingguan: 'Mingguan'
        };

        function bukaModal(card) {

            const status = {
                completed: 'Selesai',
                overdue: 'Terlambat',
                today: 'Hari Ini',
                progress: 'Sedang Berlangsung'
            };

            const pengingat = {
                0: 'Pengingat tepat waktu',
                10: '10 menit sebelum',
                60: '1 jam sebelum',
                1440: '1 hari sebelum',
                2880: '2 hari sebelum'
            };

            const tanggal = card.dataset.date.split('-');

            const tanggalFormat = new Date(
                Number(tanggal[0]),
                Number(tanggal[1]) - 1,
                Number(tanggal[2])
            ).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });

            document.getElementById('modalTitle').textContent =
                card.dataset.title;

            document.getElementById('modalStatus').textContent =
                status[card.dataset.status] || 'Sedang Berlangsung';

            document.getElementById('modalDate').textContent =
                tanggalFormat;

            document.getElementById('modalTime').textContent =
                card.dataset.time + ' WIB';

            document.getElementById('modalRepeat').textContent =
                namaPengulangan[card.dataset.repeat] || '-';

            document.getElementById('modalReminder').textContent =
                pengingat[card.dataset.reminder] || '-';

            document.getElementById('modalNote').textContent =
                card.dataset.agenda || 'Tidak ada catatan agenda.';

            detailModal.classList.add('show');
        }

        // KLIK CARD UNTUK MEMBUKA MODAL
        agendaCards.forEach(card => {

            card.addEventListener('click', function(event) {

                if (event.target.closest('.agenda-actions')) {
                    return;
                }

                bukaModal(this);

            });

        });

        // TUTUP MODAL
        closeModal.addEventListener('click', function() {
            detailModal.classList.remove('show');
        });

        detailModal.addEventListener('click', function(event) {

            if (event.target === detailModal) {
                detailModal.classList.remove('show');
            }

        });

        // TUTUP MODAL DENGAN ESCAPE
        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {
                detailModal.classList.remove('show');
            }

        });

        // MENU PENGATURAN
        const settingsButton =
            document.getElementById('settingsButton');

        const settingsMenu =
            document.getElementById('settingsMenu');

        settingsButton.addEventListener('click', function(event) {
            event.stopPropagation();
            settingsMenu.classList.toggle('show');
        });

        document.addEventListener('click', function(event) {

            if (
                !settingsMenu.contains(event.target) &&
                !settingsButton.contains(event.target)
            ) {
                settingsMenu.classList.remove('show');
            }

        });

    </script>

</body>
</html>
