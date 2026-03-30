<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel')</title>

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/plugins/monthSelect/style.css">
    <style>
        .btn {
            border-radius: .45rem;
            box-shadow: none !important;
        }

        .btn:focus,
        .btn.focus {
            box-shadow: none !important;
        }

        .btn i {
            margin-right: .35rem;
        }

        .navbar .nav-link.btn-flat-link {
            display: inline-flex;
            align-items: center;
            padding: .5rem .75rem;
        }

        .content-header h1 {
            font-size: 1.55rem;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .modal-content {
            border: 1px solid #e2e8f0;
            border-radius: .9rem;
            box-shadow: 0 16px 38px rgba(15, 23, 42, .16);
        }

        .modal-dialog.modal-md {
            max-width: 760px;
        }

        .modal-header {
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            border-bottom: 1px solid #e2e8f0;
            border-top-left-radius: .9rem;
            border-top-right-radius: .9rem;
            padding: .9rem 1rem;
        }

        .modal-title {
            font-weight: 700;
            color: #334155;
        }

        .modal-body {
            padding: 1.15rem;
        }

        .modal-footer {
            border-top: 1px solid #e2e8f0;
            background: #fcfdff;
            border-bottom-left-radius: .9rem;
            border-bottom-right-radius: .9rem;
        }

        .form-group > label {
            font-weight: 600;
            color: #334155;
            margin-bottom: .4rem;
        }

        .form-control,
        .custom-select {
            border-color: #dbe2ea;
            border-radius: .55rem;
            min-height: 40px;
        }

        .form-control:focus,
        .custom-select:focus {
            border-color: #93c5fd;
            box-shadow: 0 0 0 .15rem rgba(59, 130, 246, .14);
        }

        .select2-container--bootstrap4 .select2-selection {
            border-radius: .55rem;
            border-color: #dbe2ea;
            min-height: 40px;
        }

        .select2-container--bootstrap4 .select2-selection--single {
            height: 40px;
            padding-right: 2rem;
        }

        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            line-height: 38px;
            color: #334155;
            padding-left: .85rem;
            padding-right: 0;
        }

        .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
            height: 100%;
            width: 2rem;
            top: 0;
            right: .35rem;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow b {
            margin-top: 0 !important;
            top: auto;
        }

        .flatpickr-input[readonly] {
            background: #fff;
        }

        @media (max-width: 767.98px) {
            .main-header .navbar-nav {
                flex-direction: row;
                flex-wrap: wrap;
                gap: .25rem;
            }

            .main-header .navbar-nav .nav-item {
                margin-right: 0 !important;
            }

            .content-header {
                margin-bottom: .75rem;
            }

            .content-header h1 {
                font-size: 1.25rem;
            }

            .card-header {
                gap: .5rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle Sidebar">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="navbar-brand mb-0">Admin Wedding Book</span>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item mr-2 d-flex align-items-center text-muted small">
                <i class="fas fa-user-circle mr-1"></i>{{ auth()->user()->name ?? 'Admin' }}
            </li>
            <li class="nav-item">
                <a href="{{ route('landing') }}" target="_blank" class="nav-link btn-flat-link">
                    <i class="fas fa-external-link-alt"></i>Landing Page
                </a>
            </li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link btn-flat-link" style="border:none;">
                        <i class="fas fa-sign-out-alt"></i>Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-text font-weight-light">AdminLTE</span>
        </a>

        <div class="sidebar">
            <nav>
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MODUL UTAMA</li>
                    <li class="nav-item">
                        <a href="{{ route('admin.paket-mua') }}" class="nav-link {{ request()->routeIs('admin.paket-mua') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-gift"></i>
                            <p>Paket MUA</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.jadwal-mua') }}" class="nav-link {{ request()->routeIs('admin.jadwal-mua') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Jadwal MUA</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.booking') }}" class="nav-link {{ request()->routeIs('admin.booking') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-signature"></i>
                            <p>Booking</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

</div>

<!-- jQuery -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>

<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/plugins/monthSelect/index.js"></script>

<!-- AdminLTE JS -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function () {
        function initSelect2(scope) {
            const $scope = scope ? $(scope) : $(document);
            $scope.find('select.select2-enhanced').each(function () {
                const $select = $(this);

                if ($select.hasClass('select2-hidden-accessible')) {
                    return;
                }

                const $modalParent = $select.closest('.modal');
                $select.select2({
                    theme: 'bootstrap4',
                    width: '100%',
                    dropdownParent: $modalParent.length ? $modalParent : $(document.body),
                });
            });
        }

        function initFlatpickr(scope) {
            const root = scope || document;

            root.querySelectorAll('input.flatpickr-date').forEach(function (element) {
                if (element._flatpickr) return;
                flatpickr(element, { dateFormat: 'Y-m-d' });
            });

            root.querySelectorAll('input.flatpickr-time').forEach(function (element) {
                if (element._flatpickr) return;
                flatpickr(element, { enableTime: true, noCalendar: true, dateFormat: 'H:i', time_24hr: true });
            });
        }

        $(function () {
            initSelect2(document);
            initFlatpickr(document);

            $(document).on('shown.bs.modal', '.modal', function () {
                initSelect2(this);
                initFlatpickr(this);
            });
        });
    })();
</script>
@stack('scripts')
</body>
</html>
