<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MeetAlert</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="login-container">

        <div class="login-left">
            <div class="login-icon">🔔</div>
            <h1>MeetAlert</h1>
            <p>Smart Meeting Reminder System</p>
            <p>Pengingat jadwal meeting menjadi lebih mudah dan teratur.</p>
        </div>

        <div class="login-right">
            <h2>Selamat Datang!</h2>
            <p class="subtitle">Silakan login ke akun MeetAlert Anda.</p>

            <form method="POST" action="{{ route('login.process') }}">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                @if ($errors->any())
                    <p style="color: red; margin-bottom: 15px;">
                        {{ $errors->first() }}
                    </p>
                @endif

                <button type="submit" class="login-button">
                    Login
                </button>
            </form>
        </div>

    </div>

</body>
</html>
