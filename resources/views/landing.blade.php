<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedding Beauty Studio</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <style>
        html { scroll-behavior: smooth; }
        body { background: #f8fafc; color: #334155; overflow-x: hidden; }
        section { scroll-margin-top: 86px; }
        .soft-navbar { background: #ffffffcc; backdrop-filter: blur(6px); }
        .hero {
            background: linear-gradient(135deg, #f9f5ff 0%, #edf7ff 100%);
            padding: 112px 0 84px;
        }
        .section-title { color: #334155; font-weight: 700; }
        .section-subtitle { color: #64748b; max-width: 560px; margin: 0 auto; }
        .soft-card { border: 1px solid #e2e8f0; border-radius: 16px; box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05); }
        .soft-btn { background: #7c8db5; border: none; color: #fff; }
        .soft-btn:hover { background: #66789f; color: #fff; }
        .muted-badge { background: #e2e8f0; color: #475569; }
        .gallery-img { height: 220px; object-fit: cover; border-radius: 14px; }
        .bg-soft-1 { background: #fff7ed; }
        .bg-soft-2 { background: #eff6ff; }
        .bg-soft-3 { background: #f0fdf4; }
        .content-section { padding: 84px 0; }
        .booking-card {
            margin-top: -52px;
            margin-bottom: 22px;
            position: relative;
            z-index: 3;
        }
        .booking-featured-shell {
            background: linear-gradient(180deg, #eef4ff 0%, #f8fbff 100%);
            border: 1px solid #dbeafe;
            border-radius: 20px;
            padding: 14px;
            box-shadow: 0 12px 28px rgba(37, 99, 235, 0.08);
        }
        .booking-featured-shell .card {
            border-radius: 16px;
            border: 1px solid #e2e8f0;
        }
        .booking-head-badge {
            display: inline-block;
            background: #e0ecff;
            color: #35507a;
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .booking-feature-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }
        .booking-feature-chip {
            background: #f1f5ff;
            border: 1px solid #dbeafe;
            color: #475569;
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .hero-img {
            width: 100%;
            max-height: 520px;
            object-fit: cover;
            border-radius: 18px;
        }
        .hero-media-wrap {
            position: relative;
        }
        .hero-media-badge {
            position: absolute;
            bottom: 16px;
            left: 16px;
            background: rgba(255,255,255,.9);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13px;
            color: #475569;
        }
        .booking-info-panel {
            background: #f8fbff;
            border: 1px solid #dbeafe;
            border-radius: 14px;
            padding: 22px;
            height: 100%;
        }
        .booking-info-panel ul {
            padding-left: 18px;
            margin-bottom: 0;
        }
        .booking-info-panel li {
            margin-bottom: 10px;
            color: #475569;
        }
        .booking-info-panel h5 {
            color: #1e3a5f;
        }
        .booking-info-panel .info-note {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 16px;
        }
        .booking-form .form-group label {
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .booking-form .form-control {
            border-radius: 10px;
            border-color: #dbe2ea;
            height: 44px;
        }
        .booking-form textarea.form-control {
            min-height: 96px;
            height: auto;
        }
        .booking-form .btn {
            min-width: 180px;
            font-weight: 600;
        }
        .select2-container--bootstrap4 .select2-selection {
            border-radius: 10px;
            border-color: #dbe2ea;
            min-height: 44px;
        }
        .select2-container--bootstrap4 .select2-selection--single {
            height: 44px;
            padding-right: 2.1rem;
        }
        .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            line-height: 42px;
            padding-left: .8rem;
            padding-right: 0;
            color: #334155;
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
        .status-check-card {
            border: 1px solid #dbeafe;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
            background: #ffffff;
        }
        .status-proof-img {
            width: 100%;
            max-width: 220px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            object-fit: cover;
        }
        .flatpickr-calendar {
            border: 1px solid #dbeafe;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
        }
        .flatpickr-months .flatpickr-month,
        .flatpickr-current-month .flatpickr-monthDropdown-months,
        .flatpickr-current-month input.cur-year {
            color: #334155;
            font-weight: 600;
        }
        .flatpickr-day.selected,
        .flatpickr-day.startRange,
        .flatpickr-day.endRange,
        .flatpickr-day.selected:hover {
            background: #7c8db5;
            border-color: #7c8db5;
        }
        .flatpickr-day.today {
            border-color: #7c8db5;
            color: #64748b;
        }
        .flatpickr-day.flatpickr-disabled,
        .flatpickr-day.flatpickr-disabled:hover {
            color: #cbd5e1;
            background: #f8fafc;
            text-decoration: line-through;
            cursor: not-allowed;
        }
        #eventDatePicker {
            background-image: linear-gradient(transparent, transparent), url('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/icons/calendar3.svg');
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 40px;
        }
        .testimonial-card p { margin-bottom: 12px; min-height: 54px; }
        @media (max-width: 991.98px) {
            .hero { padding: 98px 0 52px; }
            .booking-card { margin-top: 28px; }
            .content-section { padding: 64px 0; }
            .booking-featured-shell { padding: 10px; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top soft-navbar border-bottom">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="{{ route('landing') }}">Wedding Beauty Studio</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarLanding">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarLanding">
                <ul class="navbar-nav ml-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link" href="#paket">Paket</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimoni">Testimoni</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cek-status">Cek Status</a></li>
                    <li class="nav-item"><a class="nav-link" href="#booking">Booking</a></li>
                    <li class="nav-item ml-lg-3"><a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Admin Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <span class="badge muted-badge mb-3">Premium Wedding Makeup Service</span>
                    <h1 class="display-4 font-weight-bold mb-3">Tampil Sempurna di Hari Spesial Anda</h1>
                    <p class="lead text-muted mb-4">Layanan MUA profesional dengan paket fleksibel, jadwal teratur, dan proses booking yang mudah.</p>
                    <a href="#booking" class="btn soft-btn btn-lg mr-2">Booking Sekarang</a>
                    <a href="#paket" class="btn btn-outline-secondary btn-lg">Lihat Paket</a>
                </div>
                <div class="col-lg-6">
                    <div class="hero-media-wrap">
                        <img src="https://images.pexels.com/photos/1468379/pexels-photo-1468379.jpeg?auto=compress&cs=tinysrgb&w=1200" class="hero-img shadow" alt="Wedding Makeup Hero">
                        <div class="hero-media-badge">Makeup Artist • Bridal Hairdo • Retouch</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container booking-card" id="booking">
        <div class="booking-featured-shell">
            <div class="card soft-card">
                <div class="card-body p-4 p-lg-5">
                    <span class="booking-head-badge">Fitur Utama • Booking Cepat</span>
                    <h3 class="section-title mb-2">Form Booking MUA</h3>
                    <p class="text-muted mb-3">Pilih tanggal acara yang tersedia. Tanggal yang sudah terbooking otomatis tidak bisa dipilih.</p>
                    <div class="booking-feature-list">
                        <span class="booking-feature-chip">Konfirmasi 1x24 Jam</span>
                        <span class="booking-feature-chip">Tanggal Sudah Terblokir Otomatis</span>
                        <span class="booking-feature-chip">Paket Fleksibel</span>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any() && !$errors->has('lookup'))
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <div class="row">
                        <div class="col-lg-4 mb-4 mb-lg-0">
                            <div class="booking-info-panel">
                                <h5 class="font-weight-bold mb-1">Informasi Booking</h5>
                                <p class="info-note">Isi form dengan data yang valid agar proses verifikasi lebih cepat.</p>
                                <ul>
                                    <li>Pilih paket MUA sesuai kebutuhan acara.</li>
                                    <li>Tanggal yang sudah penuh tidak bisa dipilih.</li>
                                    <li>Admin akan konfirmasi dalam 1x24 jam.</li>
                                    <li>Pembayaran DP dilakukan setelah konfirmasi.</li>
                                </ul>
                                <hr>
                                <img src="https://images.pexels.com/photos/1054132/pexels-photo-1054132.jpeg?auto=compress&cs=tinysrgb&w=1200" class="img-fluid rounded" alt="Booking Info Image">
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <form method="POST" action="{{ route('landing.booking.submit') }}" class="booking-form">
                                @csrf
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Nama Lengkap</label>
                                        <input type="text" class="form-control" name="client_name" value="{{ old('client_name') }}" placeholder="Contoh: Sari Wulandari" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>No. HP</label>
                                        <input type="text" class="form-control" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Email</label>
                                        <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Tanggal Acara</label>
                                        <input id="eventDatePicker" type="text" class="form-control" name="event_date" value="{{ old('event_date') }}" placeholder="Pilih tanggal acara" autocomplete="off" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label>Paket MUA</label>
                                        <select class="form-control select2-enhanced" name="package_id" required>
                                            <option value="">Pilih Paket</option>
                                            @foreach($packages as $package)
                                                <option value="{{ $package->id }}" {{ (string) old('package_id') === (string) $package->id ? 'selected' : '' }}>
                                                    {{ $package->name }} - Rp {{ number_format((float) $package->price, 0, ',', '.') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Catatan</label>
                                        <textarea class="form-control" name="notes" placeholder="Contoh: request makeup natural.">{{ old('notes') }}</textarea>
                                    </div>
                                </div>
                                <button type="submit" class="btn soft-btn btn-lg px-4">Kirim Booking</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section id="cek-status" class="content-section bg-white">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title">Cek Status Booking</h2>
                <p class="section-subtitle">Masukkan email atau nomor telepon yang dipakai saat booking untuk melihat detail status terbaru.</p>
            </div>

            <div class="status-check-card p-4 p-lg-5">
                <form method="POST" action="{{ route('landing.booking.check-status') }}" class="mb-4">
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-5">
                            <label>Email</label>
                            <input type="email" class="form-control" name="lookup_email" value="{{ $lookupEmail ?? '' }}" placeholder="nama@email.com">
                        </div>
                        <div class="form-group col-md-5">
                            <label>No. HP</label>
                            <input type="text" class="form-control" name="lookup_phone" value="{{ $lookupPhone ?? '' }}" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn soft-btn btn-block">Cari</button>
                        </div>
                    </div>
                </form>

                @if($errors->has('lookup'))
                    <div class="alert alert-danger">{{ $errors->first('lookup') }}</div>
                @endif

                @if(($lookupEmail ?? null) || ($lookupPhone ?? null))
                    @if(($bookingStatusResults ?? collect())->isEmpty())
                        <div class="alert alert-warning mb-0">Data booking tidak ditemukan. Pastikan email/nomor telepon sesuai data booking.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode Booking</th>
                                        <th>Nama Client</th>
                                        <th>Paket</th>
                                        <th>Tanggal Acara</th>
                                        <th>Status</th>
                                        <th>Bukti Transfer</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($bookingStatusResults as $item)
                                    <tr>
                                        <td>{{ $item->booking_code }}</td>
                                        <td>{{ $item->client_name }}</td>
                                        <td>{{ $item->package?->name ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->event_date)->translatedFormat('d F Y') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $item->status === 'confirmed' ? 'success' : ($item->status === 'new' ? 'info' : ($item->status === 'follow_up' ? 'warning' : 'danger')) }}">
                                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($item->transfer_proof_url)
                                                <a href="{{ $item->transfer_proof_url }}" target="_blank">
                                                    <img src="{{ $item->transfer_proof_url }}" alt="Bukti Transfer" class="status-proof-img">
                                                </a>
                                            @else
                                                <span class="text-muted">Belum tersedia</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </section>

    <section id="paket" class="content-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Paket MUA Populer</h2>
                <p class="section-subtitle">Pilih paket yang paling sesuai untuk hari istimewa Anda</p>
            </div>
            <div class="row">
                @forelse($packages as $package)
                    <div class="col-md-4 mb-4">
                        <div class="card soft-card h-100 {{ $loop->index % 3 === 0 ? 'bg-soft-1' : ($loop->index % 3 === 1 ? 'bg-soft-2' : 'bg-soft-3') }}">
                            <div class="card-body">
                                <h5 class="font-weight-bold">{{ $package->name }}</h5>
                                <p class="text-muted mb-2">{{ $package->facilities }}</p>
                                <p class="mb-1"><strong>Durasi:</strong> {{ $package->duration_hours }} Jam</p>
                                <p class="mb-3"><strong>Harga:</strong> Rp {{ number_format((float) $package->price, 0, ',', '.') }}</p>
                                <a href="#booking" class="btn btn-sm btn-outline-secondary">Pilih Paket</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">Belum ada paket tersedia.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="galeri" class="content-section bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Galeri Karya</h2>
                <p class="section-subtitle">Contoh hasil makeup wedding (dummy content)</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4"><img class="w-100 gallery-img" src="https://images.pexels.com/photos/2104252/pexels-photo-2104252.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Gallery 1"></div>
                <div class="col-md-4 mb-4"><img class="w-100 gallery-img" src="https://images.pexels.com/photos/265722/pexels-photo-265722.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Gallery 2"></div>
                <div class="col-md-4 mb-4"><img class="w-100 gallery-img" src="https://images.pexels.com/photos/291759/pexels-photo-291759.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Gallery 3"></div>
            </div>
        </div>
    </section>

    <section id="testimoni" class="content-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Testimoni Client</h2>
                <p class="section-subtitle">Pengalaman client yang sudah menggunakan layanan MUA kami</p>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card soft-card h-100 testimonial-card"><div class="card-body"><p>“Makeup-nya tahan lama dan natural. Tim sangat profesional!”</p><small class="text-muted">- Sari</small></div></div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card soft-card h-100 testimonial-card"><div class="card-body"><p>“Pelayanan ramah dan tepat waktu. Recommended untuk wedding.”</p><small class="text-muted">- Rina</small></div></div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card soft-card h-100 testimonial-card"><div class="card-body"><p>“Paketnya lengkap, hasilnya sesuai request.”</p><small class="text-muted">- Putri</small></div></div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 bg-white border-top">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <small class="text-muted">© {{ date('Y') }} Wedding Beauty Studio. All rights reserved.</small>
            <small class="text-muted">Dummy landing page content for development purpose.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        $(function () {
            const bookedDates = @json($bookedDates ?? []);

            $('select.select2-enhanced').select2({
                theme: 'bootstrap4',
                width: '100%'
            });

            flatpickr('#eventDatePicker', {
                dateFormat: 'Y-m-d',
                minDate: 'today',
                disable: bookedDates,
                disableMobile: true,
                locale: {
                    firstDayOfWeek: 1
                }
            });
        });
    </script>
</body>
</html>
