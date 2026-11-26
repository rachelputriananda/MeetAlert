<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Pengingat - MeetAlert</title>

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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .header h1 {
            font-size: 27px;
        }

        .header p {
            color: #7b879c;
            margin-top: 6px;
        }

        .header-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .add-btn {
            background: #244b85;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .google-btn {
            background: #fff;
            color: #315c9c;
            border: 1px solid #315c9c;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            white-space: nowrap;
            font-weight: 600;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
            overflow-x: auto;
        }

        .card h3 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            font-size: 14px;
        }

        th {
            color: #77839a;
            background: #f8f9fc;
        }

        .action a {
            text-decoration: none;
            margin-right: 8px;
            color: #315c9c;
        }

        .action .calendar-btn {
            color: #21834c;
            font-weight: 600;
        }

        .action button {
            border: none;
            background: none;
            color: #d04444;
            cursor: pointer;
            font-size: 14px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #8792a5;
        }

        .success {
            background: #e4f5eb;
            color: #21834c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #fde8e8;
            color: #c0392b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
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

    <a href="{{ route('meetings.index') }}" class="menu active">
        Agenda Pengingat
    </a>

    <a href="{{ route('notifications.index') }}" class="menu">
        Notifikasi
    </a>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Keluar</button>
    </form>

</div>

<div class="main">

    <div class="header">
        <div>
            <h1>Agenda Pengingat</h1>
            <p>Kelola semua catatan dan pengingat kegiatanmu.</p>
        </div>

        <div class="header-buttons">

            <a href="{{ route('google.redirect') }}" class="google-btn">
                Hubungkan Google Calendar
            </a>

            <a href="{{ route('meetings.create') }}" class="add-btn">
                + Tambah Pengingat
            </a>

        </div>
    </div>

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

    <div class="card">

        <h3>Daftar Pengingat</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Catatan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Pengulangan</th>
                    <th>Waktu Pengingat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($meetings as $meeting)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $meeting->title }}</td>

                        <td>{{ $meeting->agenda ?? '-' }}</td>

                        <td>{{ $meeting->meeting_date }}</td>

                        <td>{{ $meeting->start_time }}</td>

                        <td>{{ ucfirst($meeting->repeat_type) }}</td>

                        <td>
                            @switch($meeting->reminder_before_minutes)
                                @case(0)
                                    Tepat waktu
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
                        </td>

                        <td class="action">

                            <a href="{{ route('meetings.show', $meeting->id) }}">
                                Detail
                            </a>

                            <a href="{{ route('meetings.edit', $meeting->id) }}">
                                Edit
                            </a>

                            <a href="{{ route('meetings.calendar', $meeting->id) }}"
                               class="calendar-btn">
                                Kalender
                            </a>

                            <form action="{{ route('meetings.destroy', $meeting->id) }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus pengingat ini?')">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada pengingat. Silakan tambahkan pengingat baru.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
