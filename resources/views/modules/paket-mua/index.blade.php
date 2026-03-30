@extends('layouts.admin')

@section('title', 'Paket MUA')

@section('content')
<div class="content-header px-0">
    <h1 class="m-0">Modul Paket MUA</h1>
    <small class="text-muted">CRUD paket layanan MUA</small>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card card-outline card-primary">
    <div class="card-header d-flex flex-column flex-md-row align-items-md-center">
        <h3 class="card-title mb-0">Data Paket MUA</h3>
        <div class="ml-md-auto mt-2 mt-md-0 text-md-right action-header-wrap">
            <button id="btnOpenCreatePackage" class="btn btn-primary btn-sm" type="button" data-toggle="modal" data-target="#createPackageModal"><i class="fas fa-plus-circle"></i>Tambah Paket</button>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table id="tablePaketMua" class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Paket</th>
                <th>Fasilitas</th>
                <th>Durasi</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($packages as $package)
                <tr>
                    <td>{{ $package->code }}</td>
                    <td>{{ $package->name }}</td>
                    <td>{{ $package->facilities }}</td>
                    <td>{{ $package->duration_hours }} Jam</td>
                    <td>Rp {{ number_format((float) $package->price, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $package->status === 'active' ? 'success' : ($package->status === 'promo' ? 'warning' : 'secondary') }}">{{ ucfirst($package->status) }}</span></td>
                    <td class="text-nowrap">
                        <button
                            class="btn btn-info btn-sm btn-detail-package"
                            data-code="{{ $package->code }}"
                            data-name="{{ $package->name }}"
                            data-facilities="{{ $package->facilities }}"
                            data-duration="{{ $package->duration_hours }}"
                            data-price="{{ number_format((float) $package->price, 0, ',', '.') }}"
                            data-status="{{ ucfirst($package->status) }}"
                        ><i class="fas fa-eye"></i>Detail</button>
                        <button
                            class="btn btn-warning btn-sm btn-edit-package"
                            data-id="{{ $package->id }}"
                            data-code="{{ $package->code }}"
                            data-name="{{ $package->name }}"
                            data-facilities="{{ $package->facilities }}"
                            data-duration="{{ $package->duration_hours }}"
                            data-price="{{ $package->price }}"
                            data-status="{{ $package->status }}"
                            data-update-url="{{ route('admin.paket-mua.update', $package) }}"
                        ><i class="fas fa-edit"></i>Edit</button>
                        <form action="{{ route('admin.paket-mua.destroy', $package) }}" method="POST" class="d-inline delete-form">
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

<div class="modal fade" id="createPackageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form action="{{ route('admin.paket-mua.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus-circle"></i>Tambah Paket MUA</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
            <div class="modal-body">
                <div class="form-group"><label>Kode</label><input name="code" class="form-control" required></div>
                <div class="form-group"><label>Nama Paket</label><input name="name" class="form-control" required></div>
                <div class="form-group"><label>Fasilitas</label><textarea name="facilities" class="form-control" required></textarea></div>
                <div class="form-row">
                    <div class="form-group col-md-6"><label>Durasi (Jam)</label><input type="number" min="1" name="duration_hours" class="form-control" required></div>
                    <div class="form-group col-md-6"><label>Harga</label><input type="number" min="0" name="price" class="form-control" required></div>
                </div>
                <div class="form-group"><label>Status</label>
                    <select name="status" class="form-control select2-enhanced" required>
                        <option value="active">Active</option>
                        <option value="promo">Promo</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal" type="button"><i class="fas fa-times"></i>Batal</button><button class="btn btn-primary" type="submit"><i class="fas fa-save"></i>Simpan</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="editPackageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form id="editPackageForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-edit"></i>Edit Paket MUA</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
            <div class="modal-body">
                <div class="form-group"><label>Kode</label><input id="editCode" name="code" class="form-control" required></div>
                <div class="form-group"><label>Nama Paket</label><input id="editName" name="name" class="form-control" required></div>
                <div class="form-group"><label>Fasilitas</label><textarea id="editFacilities" name="facilities" class="form-control" required></textarea></div>
                <div class="form-row">
                    <div class="form-group col-md-6"><label>Durasi (Jam)</label><input id="editDuration" type="number" min="1" name="duration_hours" class="form-control" required></div>
                    <div class="form-group col-md-6"><label>Harga</label><input id="editPrice" type="number" min="0" name="price" class="form-control" required></div>
                </div>
                <div class="form-group"><label>Status</label>
                    <select id="editStatus" name="status" class="form-control select2-enhanced" required>
                        <option value="active">Active</option>
                        <option value="promo">Promo</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal" type="button"><i class="fas fa-times"></i>Batal</button><button class="btn btn-primary" type="submit"><i class="fas fa-save"></i>Update</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="detailPackageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-eye"></i>Detail Paket MUA</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 detail-table">
                        <tbody>
                            <tr><th>Kode Paket</th><td id="detailPackageCode">-</td></tr>
                            <tr><th>Nama Paket</th><td id="detailPackageName">-</td></tr>
                            <tr><th>Fasilitas</th><td id="detailPackageFacilities">-</td></tr>
                            <tr><th>Durasi</th><td id="detailPackageDuration">-</td></tr>
                            <tr><th>Harga</th><td id="detailPackagePrice">-</td></tr>
                            <tr><th>Status</th><td id="detailPackageStatus">-</td></tr>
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

        $('#tablePaketMua').DataTable();

        $('#btnOpenCreatePackage').on('click', function () {
            $('#createPackageModal').modal('show');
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

        $('.btn-edit-package').on('click', function () {
            $('#editPackageForm').attr('action', $(this).data('update-url'));
            $('#editCode').val($(this).data('code'));
            $('#editName').val($(this).data('name'));
            $('#editFacilities').val($(this).data('facilities'));
            $('#editDuration').val($(this).data('duration'));
            $('#editPrice').val($(this).data('price'));
            $('#editStatus').val($(this).data('status'));
            $('#editPackageModal').modal('show');
        });

        $('.btn-detail-package').on('click', function () {
            $('#detailPackageCode').text($(this).data('code') || '-');
            $('#detailPackageName').text($(this).data('name') || '-');
            $('#detailPackageFacilities').text($(this).data('facilities') || '-');
            $('#detailPackageDuration').text(($(this).data('duration') || '-') + ' Jam');
            $('#detailPackagePrice').text('Rp ' + ($(this).data('price') || '0'));
            $('#detailPackageStatus').text($(this).data('status') || '-');
            $('#detailPackageModal').modal('show');
        });
    });
</script>
@endpush
