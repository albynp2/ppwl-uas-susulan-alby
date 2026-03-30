@extends('layouts.admin')

@section('title', 'Users')

@section('content')
<div class="content-header px-0">
    <div class="container-fluid px-0">
        <h1 class="m-0">Users</h1>
        <small class="text-muted">Modul manajemen pengguna sistem</small>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>124</h3>
                <p>Total Users</p>
            </div>
            <div class="icon"><i class="fas fa-users"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>98</h3>
                <p>Active Users</p>
            </div>
            <div class="icon"><i class="fas fa-user-check"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>26</h3>
                <p>Pending Verification</p>
            </div>
            <div class="icon"><i class="fas fa-user-clock"></i></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar User (Contoh Tabel)</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>1</td><td>Admin Utama</td><td>admin@weddingbook.test</td><td>Super Admin</td><td><span class="badge badge-success">Active</span></td></tr>
                <tr><td>2</td><td>Operator</td><td>operator@weddingbook.test</td><td>Staff</td><td><span class="badge badge-success">Active</span></td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
