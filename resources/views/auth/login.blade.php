<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <style>
        body.login-page {
            min-height: 100vh;
            margin: 0;
            background: #f1f5f9;
            font-family: 'Source Sans Pro', sans-serif;
        }

        .login-wrapper {
            min-height: 100vh;
        }

        .hero-pane {
            position: relative;
            min-height: 360px;
            color: #fff;
            background-image: linear-gradient(145deg, rgba(15, 23, 42, 0.72), rgba(30, 41, 59, 0.45)),
                url('https://images.pexels.com/photos/1024993/pexels-photo-1024993.jpeg?auto=compress&cs=tinysrgb&w=1600');
            background-size: cover;
            background-position: center;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 540px;
            padding: 48px 40px;
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            font-size: 13px;
            margin-bottom: 18px;
        }

        .hero-title {
            font-size: 2rem;
            line-height: 1.3;
            margin-bottom: 14px;
            font-weight: 700;
        }

        .hero-desc {
            color: rgba(255, 255, 255, 0.92);
            margin-bottom: 0;
        }

        .hero-points {
            margin-top: 20px;
            padding-left: 18px;
            color: rgba(255, 255, 255, 0.9);
        }

        .hero-points li {
            margin-bottom: 6px;
        }

        .form-pane {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.1);
            background: #fff;
            overflow: hidden;
        }

        .login-card .card-body {
            padding: 28px;
        }

        .login-logo {
            margin-bottom: 8px;
        }

        .login-logo a {
            color: #334155;
            font-size: 1.7rem;
            font-weight: 700;
        }

        .login-subtitle {
            color: #64748b;
            margin-bottom: 22px;
            text-align: center;
        }

        .form-control {
            border-radius: 10px;
            border-color: #dbe2ea;
            height: 44px;
        }

        .input-group-text {
            border-radius: 0 10px 10px 0;
            border-color: #dbe2ea;
            background: #f8fafc;
            color: #64748b;
        }

        .btn {
            border-radius: 10px;
            box-shadow: none !important;
            height: 44px;
            font-weight: 600;
        }

        .btn:focus,
        .btn.focus {
            box-shadow: none !important;
        }

        @media (max-width: 991.98px) {
            .hero-pane {
                min-height: 280px;
            }

            .hero-content {
                padding: 36px 22px;
            }

            .hero-title {
                font-size: 1.55rem;
            }
        }
    </style>
</head>
<body class="hold-transition login-page">
<div class="container-fluid login-wrapper px-0">
    <div class="row no-gutters login-wrapper">
        <div class="col-lg-7 d-flex align-items-end hero-pane">
            <div class="hero-content">
                <span class="hero-badge"><i class="fas fa-gem mr-1"></i>Admin Wedding Dashboard</span>
                <h1 class="hero-title">Kelola Booking, Jadwal MUA, dan Paket Layanan dalam Satu Dashboard</h1>
                <p class="hero-desc">Halaman admin untuk memantau status booking client, upload bukti transfer, dan memastikan seluruh workflow berjalan rapi.</p>
                <ul class="hero-points">
                    <li>Monitoring booking secara real-time</li>
                    <li>Manajemen jadwal tim MUA lebih mudah</li>
                    <li>Validasi pembayaran dengan bukti transfer</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-5 form-pane">
            <div class="card login-card">
                <div class="card-body">
                    <div class="login-logo">
                        <a href="{{ route('landing') }}"><b>Admin</b> Wedding</a>
                    </div>
                    <p class="login-subtitle">Masuk untuk mengelola dashboard</p>

                    @if($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('login.post') }}" method="post">
                        @csrf
                        <div class="input-group mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
                            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
                        </div>
                        <div class="input-group mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                            <div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-sign-in-alt mr-1"></i>Sign In</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
</body>
</html>
