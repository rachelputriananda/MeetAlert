<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MeetAlert</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            background: #f4f7fb;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #102b50;
            color: white;
            padding: 30px 20px;
        }

        .sidebar h2 {
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: #d6e2f0;
            text-decoration: none;
            padding: 14px 10px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #25466f;
            color: white;
        }

        .main {
            flex: 1;
            padding: 40px;
        }

        .main h1 {
            color: #102b50;
            margin-bottom: 10px;
        }

        .welcome {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-top: 30px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }

        .welcome h2 {
            color: #102b50;
        }

        .welcome p {
            color: #64748b;
            margin-top: 12px;
            line-height: 1.6;
        }

        .logout button {
            width: 100%;
            padding: 14px 10px;
            margin-top: 20px;
            background: transparent;
            border: none;
            color: #d6e2f0;
            text-align: left;
            font-size: 16px;
            cursor: pointer;
        }

        .logout button:hover {
            color: white;
            background: #25466f;
            border-radius: 8px;
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .main {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>MeetAlert</h2>

        <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('meetings.index') }}">Agenda Pengingat</a>
        <a href="{{ route('notifications.index') }}">Notifikasi</a>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>

    <div class="main">
        <h1>Dashboard MeetAlert</h1>
        <p>Selamat datang di Smart Reminder System.</p>

        <div class="welcome">
            <h2>Halo, {{ Auth::user()->name }}! 👋</h2>

            <p>
                Selamat datang di MeetAlert. Atur semua agenda dan
                pengingat kegiatanmu agar tidak ada jadwal yang terlewat.
            </p>
        </div>
    </div>

</body>
</html>
