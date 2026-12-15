
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - HOTEL CAKRAWALA</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 15px;
            background:
                linear-gradient(rgba(15, 23, 42, 0.78), rgba(15, 23, 42, 0.82)),
                url("{{ asset('assets/images/hotel-banner.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
        }

        .hotel-logo {
            display: block;
            width: 105px;
            height: 105px;
            object-fit: contain;
            margin: 0 auto 15px;
        }

        .login-card h2 {
            text-align: center;
            margin-bottom: 9px;
            color: #172b4d;
            font-size: 27px;
            font-weight: 800;
        }

        .login-description {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 27px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #334155;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            background: #fff;
        }

        input:focus {
            outline: none;
            border-color: #172b4d;
            box-shadow: 0 0 0 3px rgba(23, 43, 77, 0.1);
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #172b4d;
            color: #fff;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #243f69;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 11px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #172b4d;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .back-link:hover {
            color: #b18b00;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }

            .hotel-logo {
                width: 90px;
                height: 90px;
            }

            .login-card h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <div class="login-card">

        <img
            src="{{ asset('assets/images/logo-hotel.png') }}"
            alt="Logo HOTEL CAKRAWALA"
            class="hotel-logo"
        >

        <h2>LOGIN ADMIN</h2>

        <p class="login-description">
            Management HOTEL CAKRAWALA
        </p>

        @if (session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit">Masuk</button>
        </form>

        <a href="/" class="back-link">Kembali ke Beranda</a>

        <div style="text-align: center; margin-top: 12px; font-size: 12px; color: #64748b;">
            Akun Demo: <strong style="color: #172b4d;">admin@hotel.com / admin123</strong>
        </div>

    </div>

</body>
</html>
