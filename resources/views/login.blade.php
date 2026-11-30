<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MeetAlert</title>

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

        .login-container {
            display: flex;
            width: 100%;
            max-width: 900px;
            height: 520px;
            max-height: calc(100dvh - 40px);
            min-height: 0;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(45, 10, 23, .22);
        }

        .login-left {
            width: 42%;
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

        .login-icon {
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

        .login-left h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .login-left p {
            font-size: 14px;
            line-height: 1.7;
            color: #f5dce3;
            margin-top: 8px;
        }

        .login-right {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px 50px;
        }

        .login-right h2 {
            color: #541b2b;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #927b83;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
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
            padding: 13px 15px;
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

        .login-button {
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
        }

        .login-button:hover {
            background: #541b2b;
        }

        .register-text {
            text-align: center;
            margin-top: 24px;
            color: #927b83;
            font-size: 14px;
        }

        .register-text a {
            color: #873b50;
            font-weight: 700;
            text-decoration: none;
        }

        .register-text a:hover {
            color: #541b2b;
            text-decoration: underline;
        }

        .success-message {
            padding: 11px 13px;
            background: #eaf7ee;
            color: #247442;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .error-message {
            color: #d93025;
            font-size: 13px;
            margin-bottom: 15px;
        }

        /* LOADING FULL SCREEN */
        .loading-overlay {
            position: fixed;
            inset: 0;
            background: rgba(255, 245, 246, 0.75);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .loading-overlay.active {
            display: flex;
        }

        .loading-spinner {
            width: 55px;
            height: 55px;
            border: 5px solid #ead5dc;
            border-top-color: #873b50;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* TAMPILAN HP */
        @media (max-width: 650px) {
            body {
                padding: 12px;
            }

            .login-container {
                flex-direction: column;
                width: 100%;
                max-width: 430px;
                height: calc(100dvh - 24px);
                max-height: none;
                border-radius: 14px;
            }

            .login-left {
                width: 100%;
                flex: 0 0 auto;
                padding: clamp(12px, 2.5dvh, 22px) 15px;
            }

            .login-icon {
                width: 50px;
                height: 50px;
                font-size: 27px;
                border-radius: 14px;
                margin-bottom: 8px;
            }

            .login-left h1 {
                font-size: 23px;
                margin-bottom: 3px;
            }

            .login-left p {
                font-size: 12px;
                line-height: 1.4;
                margin-top: 4px;
            }

            .login-right {
                flex: 1;
                justify-content: center;
                padding: 15px 25px;
                min-height: 0;
            }

            .login-right h2 {
                font-size: 23px;
                margin-bottom: 5px;
            }

            .subtitle {
                font-size: 12px;
                margin-bottom: 18px;
            }

            .form-group {
                margin-bottom: 13px;
            }

            .form-group label {
                font-size: 13px;
                margin-bottom: 6px;
            }

            .form-group input {
                padding: 11px 13px;
                font-size: 13px;
            }

            .login-button {
                padding: 12px;
                font-size: 14px;
            }

            .register-text {
                margin-top: 16px;
                font-size: 12px;
            }

            .success-message {
                padding: 8px 10px;
                font-size: 11px;
                margin-bottom: 10px;
            }

            .error-message {
                font-size: 11px;
                margin-bottom: 10px;
            }
        }

        /* HP DENGAN LAYAR PENDEK */
        @media (max-width: 650px) and (max-height: 650px) {
            .login-left {
                padding: 9px 15px;
            }

            .login-icon {
                width: 40px;
                height: 40px;
                font-size: 22px;
                margin-bottom: 5px;
            }

            .login-left h1 {
                font-size: 20px;
            }

            .login-left p {
                font-size: 11px;
                margin-top: 2px;
            }

            .login-right {
                padding: 10px 22px;
            }

            .login-right h2 {
                font-size: 20px;
            }

            .subtitle {
                margin-bottom: 12px;
            }

            .form-group {
                margin-bottom: 9px;
            }

            .form-group input {
                padding: 9px 12px;
            }

            .login-button {
                padding: 10px;
            }

            .register-text {
                margin-top: 11px;
            }
        }
    </style>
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

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}" id="loginForm">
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
                    <p class="error-message">
                        {{ $errors->first() }}
                    </p>
                @endif

                <button type="submit" class="login-button">
                    Login
                </button>
            </form>

            <p class="register-text">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar Sekarang</a>
            </p>
        </div>

    </div>

    <!-- LOADING ANIMATION -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const loadingOverlay = document.getElementById('loadingOverlay');

        loginForm.addEventListener('submit', function (event) {
            if (loginForm.checkValidity()) {
                loadingOverlay.classList.add('active');
            }
        });
    </script>

</body>
</html>
