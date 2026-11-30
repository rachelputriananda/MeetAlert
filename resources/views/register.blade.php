<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - MeetAlert</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        body {
            height: 100vh;
            height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #541b2b, #873b50, #c45d78);
        }

        .register-container {
            display: flex;
            width: 100%;
            max-width: 950px;
            height: 570px;
            max-height: calc(100dvh - 40px);
            min-height: 0;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(45, 10, 23, .22);
        }

        .register-left {
            width: 40%;
            flex-shrink: 0;
            background: linear-gradient(145deg, #541b2b, #873b50);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
        }

        .register-icon {
            width: 85px;
            height: 85px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .13);
            border-radius: 22px;
            font-size: 42px;
            margin-bottom: 25px;
            flex-shrink: 0;
        }

        .register-left h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .register-left p {
            font-size: 14px;
            line-height: 1.7;
            color: #f5dce3;
            margin-top: 8px;
        }

        .register-right {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 50px;
        }

        .register-right h2 {
            color: #541b2b;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #927b83;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            color: #541b2b;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ead5dc;
            border-radius: 9px;
            background: #fff5f6;
            outline: none;
            font-size: 14px;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #c45d78;
            background: white;
            box-shadow: 0 0 0 3px rgba(196, 93, 120, .12);
        }

        .register-button {
            width: 100%;
            padding: 14px;
            background: #873b50;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            margin-top: 5px;
        }

        .register-button:hover {
            background: #541b2b;
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            color: #927b83;
            font-size: 14px;
        }

        .login-link a {
            color: #873b50;
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            color: #541b2b;
            text-decoration: underline;
        }

        .error {
            color: #d93025;
            font-size: 12px;
            margin-top: 6px;
        }

        /* TAMPILAN HP */
        @media (max-width: 650px) {
            body {
                padding: 12px;
            }

            .register-container {
                flex-direction: column;
                width: 100%;
                max-width: 430px;
                height: calc(100dvh - 24px);
                max-height: none;
                border-radius: 14px;
            }

            .register-left {
                width: 100%;
                flex: 0 0 auto;
                padding: clamp(10px, 2dvh, 18px) 15px;
            }

            .register-icon {
                width: 48px;
                height: 48px;
                font-size: 26px;
                border-radius: 14px;
                margin-bottom: 6px;
            }

            .register-left h1 {
                font-size: 22px;
                margin-bottom: 2px;
            }

            .register-left p {
                font-size: 11px;
                line-height: 1.4;
                margin-top: 3px;
            }

            .register-right {
                flex: 1;
                justify-content: center;
                min-height: 0;
                padding: 12px 23px;
            }

            .register-right h2 {
                font-size: 22px;
                margin-bottom: 4px;
            }

            .subtitle {
                font-size: 12px;
                margin-bottom: 13px;
            }

            .form-group {
                margin-bottom: 10px;
            }

            .form-group label {
                font-size: 12px;
                margin-bottom: 5px;
            }

            .form-group input {
                padding: 9px 12px;
                font-size: 12px;
            }

            .register-button {
                padding: 11px;
                font-size: 13px;
                margin-top: 2px;
            }

            .login-link {
                margin-top: 13px;
                font-size: 12px;
            }

            .error {
                font-size: 10px;
                margin-top: 3px;
            }
        }

        /* HP DENGAN LAYAR PENDEK */
        @media (max-width: 650px) and (max-height: 700px) {
            .register-left {
                padding: 7px 15px;
            }

            .register-icon {
                width: 38px;
                height: 38px;
                font-size: 21px;
                margin-bottom: 4px;
            }

            .register-left h1 {
                font-size: 19px;
            }

            .register-left p {
                font-size: 10px;
                margin-top: 2px;
            }

            .register-right {
                padding: 8px 20px;
            }

            .register-right h2 {
                font-size: 19px;
            }

            .subtitle {
                margin-bottom: 9px;
            }

            .form-group {
                margin-bottom: 7px;
            }

            .form-group label {
                margin-bottom: 3px;
            }

            .form-group input {
                padding: 7px 10px;
            }

            .register-button {
                padding: 9px;
            }

            .login-link {
                margin-top: 9px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">

        <div class="register-left">
            <div class="register-icon">🔔</div>
            <h1>MeetAlert</h1>
            <p>Smart Meeting Reminder System</p>
            <p>Buat akun dan atur jadwal meeting agar tidak ada agenda yang terlewat.</p>
        </div>

        <div class="register-right">
            <h2>Buat Akun Baru</h2>
            <p class="subtitle">Silakan lengkapi data untuk mendaftar ke MeetAlert.</p>

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}" required>
                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}" required>
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password"
                        placeholder="Minimal 8 karakter" required>
                    @error('password')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="register-button">
                    Daftar Sekarang
                </button>
            </form>

            <div class="login-link">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login di sini</a>
            </div>
        </div>

    </div>

</body>
</html>
