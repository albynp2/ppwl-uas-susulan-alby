@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
<div class="content-header px-0">
    <div class="container-fluid px-0">
        <h1 class="m-0">Settings</h1>
        <small class="text-muted">Modul konfigurasi umum aplikasi</small>
    </div>
</div>

<div class="card card-outline card-secondary">
    <div class="card-header"><h3 class="card-title">Pengaturan Sistem</h3></div>
    <div class="card-body">
        <div class="form-group">
            <label>Nama Aplikasi</label>
            <input type="text" class="form-control" value="Wedding Book Admin" readonly>
        </div>
        <div class="form-group">
            <label>Timezone</label>
            <input type="text" class="form-control" value="Asia/Jakarta" readonly>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" checked disabled>
            <label class="form-check-label">Aktifkan notifikasi email</label>
        </div>
    </div>
</div>
@endsection
