@extends('layouts.admin')

@section('title', 'Booking')

@section('content')
<div class="content-header px-0">
    <h1 class="m-0">Modul Booking</h1>
    <small class="text-muted">CRUD booking yang masuk dari landing page</small>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card card-outline card-success">
    <div class="card-header d-flex flex-column flex-md-row align-items-md-center">
        <h3 class="card-title mb-0">Data Booking</h3>
        <div class="ml-md-auto mt-2 mt-md-0 d-flex flex-wrap justify-content-md-end" style="gap:.5rem;">
            <button id="btnOpenCreateBooking" class="btn btn-sm btn-primary" type="button" data-toggle="modal" data-target="#createBookingModal"><i class="fas fa-plus-circle"></i>Tambah Booking</button>
            <a href="{{ route('landing') }}" target="_blank" class="btn btn-sm btn-info"><i class="fas fa-external-link-alt"></i>Buka Landing Page</a>
        </div>
    </div>
    <div class="card-body table-responsive">
        <table id="tableBooking" class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Nama Client</th>
                <th>Paket</th>
                <th>Tanggal Acara</th>
                <th>No HP</th>
                <th>Bukti TF</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->booking_code }}</td>
                    <td>{{ $booking->client_name }}</td>
                    <td>{{ $booking->package?->name ?? '-' }}</td>
                    <td>{{ $booking->event_date }}</td>
                    <td>{{ $booking->phone }}</td>
                    <td>
                        @if($booking->transfer_proof_url)
                            <button
                                type="button"
                                class="btn btn-xs btn-outline-info btn-proof-preview"
                                data-proof-url="{{ $booking->transfer_proof_url }}"
                                data-proof-title="Bukti Transfer - {{ $booking->booking_code }}"
                            ><i class="fas fa-image"></i>Lihat</button>
                        @else
                            <span class="badge badge-secondary">Belum Upload</span>
                        @endif
                    </td>
                    <td><span class="badge badge-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'new' ? 'info' : ($booking->status === 'follow_up' ? 'warning' : 'danger')) }}">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</span></td>
                    <td class="text-nowrap">
                        <button
                            class="btn btn-info btn-sm btn-detail-booking"
                            data-code="{{ $booking->booking_code }}"
                            data-client="{{ $booking->client_name }}"
                            data-email="{{ $booking->email }}"
                            data-phone="{{ $booking->phone }}"
                            data-package="{{ $booking->package?->name ?? '-' }}"
                            data-date="{{ $booking->event_date }}"
                            data-notes="{{ $booking->notes }}"
                            data-status="{{ ucfirst(str_replace('_', ' ', $booking->status)) }}"
                            data-proof-url="{{ $booking->transfer_proof_url }}"
                        ><i class="fas fa-eye"></i>Detail</button>
                        <button
                            class="btn btn-warning btn-sm btn-edit-booking"
                            data-update-url="{{ route('admin.booking.update', $booking) }}"
                            data-client="{{ $booking->client_name }}"
                            data-email="{{ $booking->email }}"
                            data-phone="{{ $booking->phone }}"
                            data-package-id="{{ $booking->package_id }}"
                            data-date="{{ $booking->event_date }}"
                            data-notes="{{ $booking->notes }}"
                            data-status="{{ $booking->status }}"
                            data-proof-url="{{ $booking->transfer_proof_url }}"
                            data-has-proof="{{ $booking->transfer_proof_path ? '1' : '0' }}"
                        ><i class="fas fa-edit"></i>Edit</button>
                        <form action="{{ route('admin.booking.destroy', $booking) }}" method="POST" class="d-inline delete-form">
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

<div class="modal fade" id="createBookingModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form action="{{ route('admin.booking.store') }}" method="POST" class="modal-content" enctype="multipart/form-data">
            @csrf
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-plus-circle"></i>Tambah Booking</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
            <div class="modal-body">
                <div class="form-group"><label>Nama Client</label><input name="client_name" class="form-control" required></div>
                <div class="form-row">
                    <div class="form-group col-md-6"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="form-group col-md-6"><label>No HP</label><input name="phone" class="form-control" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6"><label>Paket</label>
                        <select name="package_id" class="form-control select2-enhanced" required>
                            <option value="">Pilih Paket</option>
                            @foreach($packages as $package)
                                <option value="{{ $package->id }}">{{ $package->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6"><label>Tanggal Acara</label><input type="text" name="event_date" class="form-control flatpickr-date" required></div>
                </div>
                <div class="form-group"><label>Catatan</label><textarea name="notes" class="form-control"></textarea></div>
                <div class="form-group">
                    <label>Upload Bukti Transfer (oleh Admin)</label>
                    <div id="createTransferDropzone" class="proof-dropzone" data-input="#createTransferProof">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p class="mb-1">Drag & drop file bukti transfer di sini</p>
                        <small>atau klik untuk pilih file (JPG/PNG, max 2MB)</small>
                        <div id="createTransferFileName" class="proof-dropzone-file mt-2">Belum ada file dipilih</div>
                        <img id="createTransferThumb" class="proof-dropzone-thumb d-none" alt="Preview Bukti Transfer">
                    </div>
                    <input id="createTransferProof" type="file" name="transfer_proof" class="d-none" accept="image/png,image/jpeg,image/jpg">
                    <small class="text-muted">Format: JPG/PNG, maksimal 2MB.</small>
                </div>
                <div class="form-group"><label>Status</label>
                    <select id="createBookingStatus" name="status" class="form-control select2-enhanced" required>
                        <option value="new">New</option>
                        <option value="confirmed" disabled>Confirmed (butuh bukti TF)</option>
                        <option value="follow_up">Follow Up</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal" type="button"><i class="fas fa-times"></i>Batal</button><button class="btn btn-primary" type="submit"><i class="fas fa-save"></i>Simpan</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="editBookingModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <form id="editBookingForm" method="POST" class="modal-content" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-edit"></i>Edit Booking</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
            <div class="modal-body">
                <div class="form-group"><label>Nama Client</label><input id="editClient" name="client_name" class="form-control" required></div>
                <div class="form-row">
                    <div class="form-group col-md-6"><label>Email</label><input id="editEmail" type="email" name="email" class="form-control" required></div>
                    <div class="form-group col-md-6"><label>No HP</label><input id="editPhone" name="phone" class="form-control" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6"><label>Paket</label>
                        <select id="editPackage" name="package_id" class="form-control select2-enhanced" required>
                            <option value="">Pilih Paket</option>
                            @foreach($packages as $package)
                                <option value="{{ $package->id }}">{{ $package->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-6"><label>Tanggal Acara</label><input id="editDate" type="text" name="event_date" class="form-control flatpickr-date" required></div>
                </div>
                <div class="form-group"><label>Catatan</label><textarea id="editNotes" name="notes" class="form-control"></textarea></div>
                <div class="form-group">
                    <label>Bukti Transfer Saat Ini</label>
                    <div id="currentTransferProof" class="mb-2"></div>
                    <label>Upload Ulang Bukti Transfer (oleh Admin)</label>
                    <div id="editTransferDropzone" class="proof-dropzone" data-input="#editTransferProof">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p class="mb-1">Drag & drop file baru untuk mengganti bukti transfer</p>
                        <small>atau klik untuk pilih file (JPG/PNG, max 2MB)</small>
                        <div id="editTransferFileName" class="proof-dropzone-file mt-2">Belum ada file dipilih</div>
                        <img id="editTransferThumb" class="proof-dropzone-thumb d-none" alt="Preview Bukti Transfer Baru">
                    </div>
                    <input id="editTransferProof" type="file" name="transfer_proof" class="d-none" accept="image/png,image/jpeg,image/jpg">
                    <small class="text-muted">Jika diisi, file lama akan diganti.</small>
                </div>
                <div class="form-group"><label>Status</label>
                    <select id="editBookingStatus" name="status" class="form-control select2-enhanced" required>
                        <option value="new">New</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="follow_up">Follow Up</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal" type="button"><i class="fas fa-times"></i>Batal</button><button class="btn btn-primary" type="submit"><i class="fas fa-save"></i>Update</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="detailBookingModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-eye"></i>Detail Booking</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="table-responsive mb-3">
                    <table class="table table-bordered mb-0 detail-table">
                        <tbody>
                            <tr><th>Kode Booking</th><td id="detailBookingCode">-</td></tr>
                            <tr><th>Nama Client</th><td id="detailBookingClient">-</td></tr>
                            <tr><th>Email</th><td id="detailBookingEmail">-</td></tr>
                            <tr><th>No HP</th><td id="detailBookingPhone">-</td></tr>
                            <tr><th>Paket</th><td id="detailBookingPackage">-</td></tr>
                            <tr><th>Tanggal Acara</th><td id="detailBookingDate">-</td></tr>
                            <tr><th>Status</th><td id="detailBookingStatus">-</td></tr>
                            <tr><th>Catatan</th><td id="detailBookingNotes">-</td></tr>
                        </tbody>
                    </table>
                </div>
                <div>
                    <h6 class="font-weight-bold text-muted mb-2">Bukti Transfer</h6>
                    <div id="detailBookingProof">-</div>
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

    .proof-inline-image {
        width: 100%;
        max-width: 220px;
        border-radius: 10px;
        border: 1px solid #dbe2ea;
        object-fit: contain;
        background: #fff;
        padding: 4px;
    }

    .proof-preview-wrap {
        text-align: center;
    }

    .proof-caption {
        display: block;
        font-size: .82rem;
        color: #64748b;
        margin-top: .5rem;
    }

    .proof-dropzone {
        border: 2px dashed #bfdbfe;
        border-radius: 12px;
        background: #f8fbff;
        text-align: center;
        padding: 16px 12px;
        cursor: pointer;
        transition: all .2s ease;
    }

    .proof-dropzone:hover,
    .proof-dropzone.is-dragover {
        border-color: #60a5fa;
        background: #eff6ff;
    }

    .proof-dropzone i {
        font-size: 20px;
        color: #3b82f6;
        margin-bottom: 6px;
    }

    .proof-dropzone p {
        font-weight: 600;
        color: #334155;
    }

    .proof-dropzone small {
        color: #64748b;
    }

    .proof-dropzone-file {
        color: #475569;
        font-size: .85rem;
        font-weight: 600;
    }

    .proof-dropzone-thumb {
        margin-top: 12px;
        width: 100%;
        max-width: 180px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 3px;
        background: #fff;
        object-fit: contain;
    }

    @media (min-width: 576px) {
        .proof-inline-image {
            max-width: 280px;
        }
    }

    @media (min-width: 992px) {
        .proof-inline-image {
            max-width: 360px;
        }
    }

    @media (max-width: 767.98px) {
        .card-header .btn,
        .card-header a.btn {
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
        function updateDropzoneFileName(inputSelector, labelSelector) {
            const inputElement = $(inputSelector).get(0);
            const fileName = inputElement && inputElement.files && inputElement.files.length
                ? inputElement.files[0].name
                : 'Belum ada file dipilih';

            $(labelSelector).text(fileName);
        }

        function updateDropzoneThumbnail(inputSelector, thumbnailSelector) {
            const inputElement = $(inputSelector).get(0);
            const $thumb = $(thumbnailSelector);

            if (inputElement && inputElement.files && inputElement.files.length) {
                const file = inputElement.files[0];
                if (file && file.type && file.type.startsWith('image/')) {
                    const objectUrl = URL.createObjectURL(file);
                    $thumb.attr('src', objectUrl).removeClass('d-none');

                    $thumb.off('load.cleanup').on('load.cleanup', function () {
                        URL.revokeObjectURL(objectUrl);
                    });
                    return;
                }
            }

            $thumb.attr('src', '').addClass('d-none');
        }

        function bindDropzone(dropzoneSelector, inputSelector, labelSelector, thumbnailSelector) {
            const $dropzone = $(dropzoneSelector);
            const $input = $(inputSelector);

            $dropzone.on('click', function () {
                $input.trigger('click');
            });

            $dropzone.on('dragenter dragover', function (event) {
                event.preventDefault();
                event.stopPropagation();
                $dropzone.addClass('is-dragover');
            });

            $dropzone.on('dragleave dragend drop', function (event) {
                event.preventDefault();
                event.stopPropagation();
                $dropzone.removeClass('is-dragover');
            });

            $dropzone.on('drop', function (event) {
                const files = event.originalEvent && event.originalEvent.dataTransfer
                    ? event.originalEvent.dataTransfer.files
                    : null;

                if (files && files.length) {
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(files[0]);
                    $input.get(0).files = dataTransfer.files;
                    $input.trigger('change');
                }
            });

            $input.on('change', function () {
                updateDropzoneFileName(inputSelector, labelSelector);
                updateDropzoneThumbnail(inputSelector, thumbnailSelector);
            });
        }

        function toggleConfirmedOption(selectElement, enabled) {
            const confirmedOption = selectElement.find('option[value="confirmed"]');
            confirmedOption.prop('disabled', !enabled);

            if (!enabled && selectElement.val() === 'confirmed') {
                selectElement.val('follow_up');
            }
        }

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

        $('#tableBooking').DataTable();

        bindDropzone('#createTransferDropzone', '#createTransferProof', '#createTransferFileName', '#createTransferThumb');
        bindDropzone('#editTransferDropzone', '#editTransferProof', '#editTransferFileName', '#editTransferThumb');

        toggleConfirmedOption($('#createBookingStatus'), false);

        $('#createTransferProof').on('change', function () {
            toggleConfirmedOption($('#createBookingStatus'), this.files && this.files.length > 0);
        });

        $('#createBookingModal').on('show.bs.modal', function () {
            const createProofInput = $('#createTransferProof').get(0);
            const hasCreateProof = createProofInput && createProofInput.files && createProofInput.files.length > 0;
            toggleConfirmedOption($('#createBookingStatus'), hasCreateProof);
            updateDropzoneFileName('#createTransferProof', '#createTransferFileName');
            updateDropzoneThumbnail('#createTransferProof', '#createTransferThumb');
        });

        $('#createBookingModal').on('hidden.bs.modal', function () {
            $('#createTransferProof').val('');
            updateDropzoneFileName('#createTransferProof', '#createTransferFileName');
            updateDropzoneThumbnail('#createTransferProof', '#createTransferThumb');
            toggleConfirmedOption($('#createBookingStatus'), false);
        });

        $('#btnOpenCreateBooking').on('click', function () {
            $('#createBookingModal').modal('show');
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

        $(document).on('click', '.btn-proof-preview', function () {
            const proofUrl = $(this).data('proof-url');
            const proofTitle = $(this).data('proof-title') || 'Bukti Transfer';

            if (!proofUrl) {
                Swal.fire({
                    icon: 'info',
                    title: 'Info',
                    text: 'Bukti transfer belum tersedia.',
                });
                return;
            }

            Swal.fire({
                title: proofTitle,
                imageUrl: proofUrl,
                imageAlt: proofTitle,
                confirmButtonText: 'Tutup',
                width: 640,
            });
        });

        $('.btn-edit-booking').on('click', function () {
            $('#editBookingForm').attr('action', $(this).data('update-url'));
            $('#editClient').val($(this).data('client'));
            $('#editEmail').val($(this).data('email'));
            $('#editPhone').val($(this).data('phone'));
            $('#editPackage').val($(this).data('package-id')).trigger('change');
            $('#editDate').val($(this).data('date'));
            $('#editNotes').val($(this).data('notes'));
            $('#editBookingStatus').val($(this).data('status')).trigger('change');

            const hasProof = String($(this).data('has-proof')) === '1';
            const proofUrl = $(this).data('proof-url');

            $('#editTransferProof').val('');
            updateDropzoneFileName('#editTransferProof', '#editTransferFileName');
            updateDropzoneThumbnail('#editTransferProof', '#editTransferThumb');

            if (proofUrl) {
                $('#currentTransferProof').html(
                    '<div class="proof-preview-wrap">' +
                        '<img src="' + proofUrl + '" alt="Bukti Transfer Saat Ini" class="proof-inline-image">' +
                        '<span class="proof-caption">Bukti transfer sudah terupload</span>' +
                    '</div>'
                );
            } else {
                $('#currentTransferProof').html(
                    '<div class="proof-preview-wrap">' +
                        '<span class="badge badge-secondary">Belum ada bukti transfer</span>' +
                        '<span class="proof-caption">Silakan upload bukti transfer untuk konfirmasi</span>' +
                    '</div>'
                );
            }

            toggleConfirmedOption($('#editBookingStatus'), hasProof);

            $('#editTransferProof').off('change').on('change', function () {
                updateDropzoneFileName('#editTransferProof', '#editTransferFileName');
                updateDropzoneThumbnail('#editTransferProof', '#editTransferThumb');
                toggleConfirmedOption($('#editBookingStatus'), hasProof || (this.files && this.files.length > 0));
            });

            $('#editBookingModal').modal('show');
        });

        $('.btn-detail-booking').on('click', function () {
            $('#detailBookingCode').text($(this).data('code') || '-');
            $('#detailBookingClient').text($(this).data('client') || '-');
            $('#detailBookingEmail').text($(this).data('email') || '-');
            $('#detailBookingPhone').text($(this).data('phone') || '-');
            $('#detailBookingPackage').text($(this).data('package') || '-');
            $('#detailBookingDate').text($(this).data('date') || '-');
            $('#detailBookingStatus').text($(this).data('status') || '-');
            $('#detailBookingNotes').text($(this).data('notes') || '-');

            const proofUrl = $(this).data('proof-url');
            if (proofUrl) {
                $('#detailBookingProof').html(
                    '<div class="proof-preview-wrap">' +
                        '<img src="' + proofUrl + '" alt="Bukti Transfer" class="proof-inline-image">' +
                        '<span class="proof-caption">Bukti transfer tersedia</span>' +
                    '</div>'
                );
            } else {
                $('#detailBookingProof').html(
                    '<div class="proof-preview-wrap">' +
                        '<span class="badge badge-secondary">Belum ada bukti transfer</span>' +
                        '<span class="proof-caption">Status belum dapat dikonfirmasi tanpa bukti transfer</span>' +
                    '</div>'
                );
            }

            $('#detailBookingModal').modal('show');
        });
    });
</script>
@endpush
