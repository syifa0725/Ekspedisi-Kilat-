
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Priangan Kilat Express</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #EAF6FC, #C5E5F5, #A7D8F0);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 540px;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            display: flex;
            box-shadow: 0 15px 45px rgba(52, 91, 115, 0.15);
        }

        .login-left {
            width: 48%;
            background: linear-gradient(145deg, #438FB8, #75C1E3);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-left::before,
        .login-left::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50%;
        }

        .login-left::before {
            width: 300px;
            height: 300px;
            right: -120px;
            top: -100px;
        }

        .login-left::after {
            width: 220px;
            height: 220px;
            left: -100px;
            bottom: -80px;
        }

        .brand-icon {
            font-size: 55px;
            margin-bottom: 20px;
        }

        .brand-name {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.3;
        }

        .brand-subtitle {
            font-size: 14px;
            letter-spacing: 3px;
            margin-top: 5px;
            opacity: 0.9;
        }

        .brand-description {
            margin-top: 30px;
            font-size: 13px;
            line-height: 1.9;
            color: rgba(255,255,255,0.9);
        }

        .login-right {
            width: 52%;
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-title {
            color: #345B73;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #91A2AE;
            font-size: 13px;
            margin-bottom: 32px;
        }

        .form-label {
            color: #45677D;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-control {
            padding: 13px 15px;
            border: 1px solid #DCE7ED;
            border-radius: 9px;
            font-size: 13px;
            background: #FAFCFD;
        }

        .form-control:focus {
            border-color: #75BDE0;
            box-shadow: 0 0 0 3px rgba(117, 189, 224, 0.15);
            background: white;
        }

        .mb-3 {
            margin-bottom: 22px !important;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(90deg, #438FB8, #70BDE0);
            color: white;
            font-size: 14px;
            font-weight: 600;
            margin-top: 8px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: linear-gradient(90deg, #347FA8, #58A9D2);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(67, 143, 184, 0.2);
        }

        .login-footer {
            text-align: center;
            color: #A0AFB9;
            font-size: 11px;
            margin-top: 35px;
        }

        @media (max-width: 768px) {
            .login-container {
                max-width: 430px;
            }

            .login-left {
                display: none;
            }

            .login-right {
                width: 100%;
                padding: 45px 30px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-left">
            
            <div class="brand-name">
                PRIANGAN<br>KILAT
            </div>

            <div class="brand-subtitle">
                EXPRESS
            </div>

            <div class="brand-description">
                Sistem Informasi Manajemen Ekspedisi
            </div>
        </div>

        <div class="login-right">

            <h3 class="login-title">Selamat Datang!</h3>

            <p class="login-subtitle">
                Silakan masuk untuk mengakses sistem.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger" style="font-size: 13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username</label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-login">
                    Masuk
                </button>
            </form>

             <a href="{{ route('cek-resi.form') }}"
               class="btn btn-outline-primary w-100 mt-3"
               style="border-radius: 9px; padding: 12px; font-size: 14px; font-weight: 600;">
                Cek Resi
            </a>

            <div class="login-footer">
                 2026 Priangan Kilat Express
                <br>
                Sistem Informasi Ekspedisi
            </div>

        </div>

    </div>

</body>
</html>
