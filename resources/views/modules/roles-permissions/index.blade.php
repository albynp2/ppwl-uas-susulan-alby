@extends('layouts.admin')

@section('title', 'Roles & Permissions')

@section('content')
<div class="content-header px-0">
    <div class="container-fluid px-0">
        <h1 class="m-0">Roles & Permissions</h1>
        <small class="text-muted">Modul pengaturan hak akses pengguna</small>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Roles</h3></div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between"><span>Super Admin</span><span class="badge badge-primary">All Access</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Staff</span><span class="badge badge-info">Limited</span></li>
                    <li class="list-group-item d-flex justify-content-between"><span>Viewer</span><span class="badge badge-secondary">Read Only</span></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-success">
            <div class="card-header"><h3 class="card-title">Permissions</h3></div>
            <div class="card-body">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" checked disabled>
                    <label class="form-check-label">create-booking</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" checked disabled>
                    <label class="form-check-label">update-booking</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" checked disabled>
                    <label class="form-check-label">manage-users</label>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
