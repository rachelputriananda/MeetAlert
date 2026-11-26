
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pimpinan - MeetAlert</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f1f5f9;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #102b50;
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .sidebar h2 {
            margin-bottom: 40px;
        }

        .sidebar p,
        .sidebar a {
            display: block;
            margin-bottom: 25px;
            color: #d6e2f0;
            text-decoration: none;
            font-size: 16px;
        }

        .sidebar a:hover {
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #102b50;
            margin-bottom: 8px;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .logout-button {
            margin-top: 30px;
            width: 100%;
            padding: 12px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>🔔 MeetAlert</h2>

        <p>Dashboard</p>

        <a href="{{ route('meetings.index') }}">
            Jadwal Meeting
        </a>

        <a href="{{ route('notifications.index') }}">
            Notifikasi Meeting
        </a>

        <p>Riwayat Meeting</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>
    </div>

    <div class="main">
        <div class="header">
            <h1>Dashboard Pimpinan</h1>
            <p>Selamat datang di sistem MeetAlert.</p>
        </div>

        <div class="welcome">
            <h2>Halo, {{ auth()->user()->name }}! 👋</h2>
            <p>Di sini Anda dapat melihat jadwal meeting dan menerima pengingat meeting.</p>
        </div>
    </div>

</body>
</html>
