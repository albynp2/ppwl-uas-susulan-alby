@extends('layouts.admin')

@section('title', 'Jadwal MUA')

@section('content')
<div class="content-header px-0">
    <h1 class="m-0">Modul Jadwal MUA</h1>
    <small class="text-muted">CRUD jadwal MUA</small>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card card-outline card-info">
    <div class="card-header d-flex flex-column flex-md-row align-items-md-center">
        <h3 class="card-title mb-0">Data Jadwal MUA</h3>
        <div class="ml-md-auto mt-2 mt-md-0 text-md-right action-header-wrap">
            <button id="btnOpenCreateSchedule" class="btn btn-primary btn-sm" type="button" data-toggle="modal" data-target="#createScheduleModal"><i class="fas fa-plus-circle"></i>Tambah Jadwal</button>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table id="tableJadwalMua" class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Nama MUA</th>
                <th>Lokasi</th>
                <th>Kode Booking</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($schedules as $schedule)
                <tr>
                    <td>{{ $schedule->schedule_date }}</td>
                    <td>{{ \Carbon\Carbon::parse($schedule->schedule_time)->format('H:i') }}</td>
                    <td>{{ $schedule->mua_name }}</td>
                    <td>{{ $schedule->location }}</td>
                    <td>{{ $schedule->booking_code }}</td>
                    <td><span class="badge badge-{{ $schedule->status === 'scheduled' ? 'success' : ($schedule->status === 'pending' ? 'warning' : ($schedule->status === 'completed' ? 'info' : 'danger')) }}">{{ ucfirst($schedule->status) }}</span></td>
                    <td class="text-nowrap">
                        <button
                            class="btn btn-info btn-sm btn-detail-schedule"
                            data-date="{{ $schedule->schedule_date }}"
                            data-time="{{ \Carbon\Carbon::parse($schedule->schedule_time)->format('H:i') }}"
                            data-mua="{{ $schedule->mua_name }}"
                            data-location="{{ $schedule->location }}"
                            data-booking="{{ $schedule->booking_code }}"
                            data-status="{{ ucfirst($schedule->status) }}"
                        ><i class="fas fa-eye"></i>Detail</button>
                        <button
                            class="btn btn-warning btn-sm btn-edit-schedule"
                            data-update-url="{{ route('admin.jadwal-mua.update', $schedule) }}"
                            data-date="{{ $schedule->schedule_date }}"
                            data-time="{{ \Carbon\Carbon::parse($schedule->schedule_time)->format('H:i') }}"
                            data-mua="{{ $schedule->mua_name }}"
                            data-location="{{ $schedule->location }}"
                            data-booking="{{ $schedule->booking_code }}"
                            data-status="{{ $schedule->status }}"
                        ><i class="fas fa-edit"></i>Edit</button>
                        <form action="{{ route('admin.jadwal-mua.destroy', $schedule) }}" method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit"><i class="fas fa-trash-alt"></i>Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="createScheduleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form action="{{ route('admin.jadwal-mua.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus-circle"></i>Tambah Jadwal MUA</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group col-md-6"><label>Tanggal</label><input type="text" name="schedule_date" class="form-control flatpickr-date" required></div>
                    <div class="form-group col-md-6"><label>Jam</label><input type="text" name="schedule_time" class="form-control flatpickr-time" required></div>
                </div>
                <div class="form-group"><label>Nama MUA</label><input name="mua_name" class="form-control" required></div>
                <div class="form-group"><label>Lokasi</label><input name="location" class="form-control" required></div>
                <div class="form-group"><label>Kode Booking</label><input name="booking_code" class="form-control"></div>
                <div class="form-group"><label>Status</label>
                    <select name="status" class="form-control select2-enhanced" required>
                        <option value="scheduled">Scheduled</option>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal" type="button"><i class="fas fa-times"></i>Batal</button><button class="btn btn-primary" type="submit"><i class="fas fa-save"></i>Simpan</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="editScheduleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form id="editScheduleForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-edit"></i>Edit Jadwal MUA</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group col-md-6"><label>Tanggal</label><input id="editScheduleDate" type="text" name="schedule_date" class="form-control flatpickr-date" required></div>
                    <div class="form-group col-md-6"><label>Jam</label><input id="editScheduleTime" type="text" name="schedule_time" class="form-control flatpickr-time" required></div>
                </div>
                <div class="form-group"><label>Nama MUA</label><input id="editMuaName" name="mua_name" class="form-control" required></div>
                <div class="form-group"><label>Lokasi</label><input id="editLocation" name="location" class="form-control" required></div>
                <div class="form-group"><label>Kode Booking</label><input id="editBookingCode" name="booking_code" class="form-control"></div>
                <div class="form-group"><label>Status</label>
                    <select id="editScheduleStatus" name="status" class="form-control select2-enhanced" required>
                        <option value="scheduled">Scheduled</option>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal" type="button"><i class="fas fa-times"></i>Batal</button><button class="btn btn-primary" type="submit"><i class="fas fa-save"></i>Update</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="detailScheduleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-eye"></i>Detail Jadwal MUA</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 detail-table">
                        <tbody>
                            <tr><th>Tanggal</th><td id="detailScheduleDate">-</td></tr>
                            <tr><th>Jam</th><td id="detailScheduleTime">-</td></tr>
                            <tr><th>Nama MUA</th><td id="detailScheduleMua">-</td></tr>
                            <tr><th>Lokasi</th><td id="detailScheduleLocation">-</td></tr>
                            <tr><th>Kode Booking</th><td id="detailScheduleBooking">-</td></tr>
                            <tr><th>Status</th><td id="detailScheduleStatus">-</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal" type="button"><i class="fas fa-times"></i>Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
<style>
    .detail-table th {
        width: 220px;
        background: #f8fafc;
        color: #334155;
    }

    .action-header-wrap {
        width: 100%;
    }

    @media (min-width: 768px) {
        .action-header-wrap {
            width: auto;
        }
    }

    @media (max-width: 767.98px) {
        .card-header .btn {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(function () {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: @json(session('success')),
                timer: 1800,
                showConfirmButton: false,
            });

            setTimeout(function () {
                window.location.href = '{{ url()->current() }}';
            }, 1900);
        @endif

        $('#tableJadwalMua').DataTable();

        $('#btnOpenCreateSchedule').on('click', function () {
            $('#createScheduleModal').modal('show');
        });

        $('.delete-form').on('submit', function (e) {
            e.preventDefault();
            const form = this;

            Swal.fire({
                title: 'Yakin hapus data ini?',
                text: 'Data yang dihapus tidak bisa dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        $('.btn-edit-schedule').on('click', function () {
            $('#editScheduleForm').attr('action', $(this).data('update-url'));
            $('#editScheduleDate').val($(this).data('date'));
            $('#editScheduleTime').val($(this).data('time'));
            $('#editMuaName').val($(this).data('mua'));
            $('#editLocation').val($(this).data('location'));
            $('#editBookingCode').val($(this).data('booking'));
            $('#editScheduleStatus').val($(this).data('status'));
            $('#editScheduleModal').modal('show');
        });

        $('.btn-detail-schedule').on('click', function () {
            $('#detailScheduleDate').text($(this).data('date') || '-');
            $('#detailScheduleTime').text($(this).data('time') || '-');
            $('#detailScheduleMua').text($(this).data('mua') || '-');
            $('#detailScheduleLocation').text($(this).data('location') || '-');
            $('#detailScheduleBooking').text($(this).data('booking') || '-');
            $('#detailScheduleStatus').text($(this).data('status') || '-');
            $('#detailScheduleModal').modal('show');
        });
    });
</script>
@endpush
