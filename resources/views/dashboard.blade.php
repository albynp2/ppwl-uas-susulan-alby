@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="content-header px-0">
        <h1 class="m-0">Dashboard</h1>
        <small class="text-muted">Ringkasan booking, paket, dan jadwal MUA</small>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-success">
                <div class="card-header d-flex flex-column flex-md-row align-items-md-center">
                    <h3 class="card-title mb-0">Statistik Booking Harian (1 Bulan Penuh)</h3>
                    <form id="monthFilterForm" method="GET" action="{{ route('dashboard') }}" class="ml-md-auto mt-2 mt-md-0 d-flex flex-wrap align-items-center" style="gap:8px;">
                        <label for="monthFilter" class="mb-0 small text-muted mr-1">
                            <i class="fas fa-calendar-alt mr-1"></i>Filter Bulan:
                        </label>
                        <input
                            id="monthFilter"
                            type="text"
                            name="month"
                            class="form-control form-control-sm flatpickr-month"
                            style="width:160px;"
                            value="{{ $selectedMonth }}"
                            autocomplete="off"
                        >
                        <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter"></i>Terapkan</button>
                    </form>
                </div>
                <div class="card-body">
                    <canvas id="bookingDailyBarChart" style="min-height: 320px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Statistik Booking per Bulan (1 Tahun Berjalan)</h3>
                </div>
                <div class="card-body">
                    <canvas id="bookingBarChart" style="min-height: 320px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Google Calendar Booking</h3>
                </div>
                <div class="card-body">
                    <div id="bookingCalendar"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="bookingDetailModal" tabindex="-1" role="dialog" aria-labelledby="bookingDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookingDetailModalLabel">Detail Booking</h5>
                    <button id="btnCloseModalIcon" type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 35%;">Kode Booking</th>
                                <td id="detailKode">-</td>
                            </tr>
                            <tr>
                                <th>Nama Client</th>
                                <td id="detailClient">-</td>
                            </tr>
                            <tr>
                                <th>Paket</th>
                                <td id="detailPaket">-</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td id="detailTanggal">-</td>
                            </tr>
                            <tr>
                                <th>Jam</th>
                                <td id="detailJam">-</td>
                            </tr>
                            <tr>
                                <th>Lokasi</th>
                                <td id="detailLokasi">-</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td id="detailStatus">-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button id="btnCloseModalFooter" type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" />
    <style>
        @media (max-width: 767.98px) {
            #bookingCalendar {
                min-width: 100%;
                overflow-x: auto;
            }

            #monthFilterForm {
                width: 100%;
            }

            #monthFilter {
                width: 100% !important;
                max-width: 100%;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script>
        const softPalette = [
            '#a8dadc', '#bde0fe', '#cdb4db', '#ffd6a5', '#b7e4c7', '#fbc4ab',
            '#cfe1b9', '#d0f4de', '#cdeac0', '#e2ece9', '#bee1e6', '#e4c1f9',
            '#fde2e4', '#dfe7fd', '#e2f0cb', '#b8c0ff', '#ffc8dd', '#99d98c',
            '#90e0ef', '#d9ed92', '#f1c0e8', '#b9fbc0', '#f8edeb', '#d8e2dc',
            '#f7cad0', '#f5ebe0', '#e3d5ca', '#d6ccc2', '#e9edc9', '#ccd5ae',
            '#e0fbfc'
        ];

        const monthlySoftPalette = [
            '#a8dadc', '#bde0fe', '#cdb4db', '#ffd6a5', '#b7e4c7', '#fbc4ab',
            '#cfe1b9', '#d0f4de', '#cdeac0', '#bee1e6', '#e4c1f9', '#fde2e4'
        ];

        const dailyData = @json($dailyChartData);
        const dailyBarColors = dailyData.map((_, index) => softPalette[index % softPalette.length]);

        const bookingDailyChartCtx = document.getElementById('bookingDailyBarChart');
        new Chart(bookingDailyChartCtx, {
            type: 'bar',
            data: {
                labels: @json($dailyChartLabels),
                datasets: [{
                    label: 'Jumlah Booking Harian',
                    data: dailyData,
                    borderWidth: 1,
                    backgroundColor: dailyBarColors,
                    borderColor: '#9aa0a6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        const bookingChartCtx = document.getElementById('bookingBarChart');
        new Chart(bookingChartCtx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Jumlah Booking',
                    data: @json($chartData),
                    borderWidth: 1,
                    backgroundColor: monthlySoftPalette,
                    borderColor: '#9aa0a6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const closeByIcon = document.getElementById('btnCloseModalIcon');
            const closeByFooter = document.getElementById('btnCloseModalFooter');

            if (closeByIcon) {
                closeByIcon.addEventListener('click', function() {
                    $('#bookingDetailModal').modal('hide');
                });
            }

            if (closeByFooter) {
                closeByFooter.addEventListener('click', function() {
                    $('#bookingDetailModal').modal('hide');
                });
            }

            flatpickr('#monthFilter', {
                dateFormat: 'Y-m',
                plugins: [new monthSelectPlugin({ shorthand: true, dateFormat: 'Y-m', altFormat: 'F Y' })],
                onChange: function () {
                    $('#monthFilterForm').submit();
                }
            });

            const calendarEl = document.getElementById('bookingCalendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                height: 650,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: @json($calendarEvents),
                eventDidMount: function(info) {
                    info.el.style.cursor = 'pointer';
                },
                eventClick: function(info) {
                    const eventData = info.event;
                    const props = eventData.extendedProps || {};
                    const startDate = eventData.start;

                    const formattedDate = startDate
                        ? startDate.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })
                        : '-';

                    const formattedTime = startDate
                        ? startDate.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                        : '-';

                    document.getElementById('detailKode').textContent = props.kode_booking || '-';
                    document.getElementById('detailClient').textContent = props.client || '-';
                    document.getElementById('detailPaket').textContent = props.paket || '-';
                    document.getElementById('detailTanggal').textContent = formattedDate;
                    document.getElementById('detailJam').textContent = formattedTime;
                    document.getElementById('detailLokasi').textContent = props.lokasi || '-';
                    document.getElementById('detailStatus').textContent = props.status || '-';

                    $('#bookingDetailModal').modal('show');
                }
            });
            calendar.render();
        });
    </script>
@endpush
