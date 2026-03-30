@extends('layouts.admin')

@section('title', 'Profile')

@section('content')
<div class="content-header px-0">
    <div class="container-fluid px-0">
        <h1 class="m-0">Profile</h1>
        <small class="text-muted">Modul profil admin</small>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle" src="https://ui-avatars.com/api/?name=Admin+User" alt="User profile picture">
                </div>
                <h3 class="profile-username text-center">Admin User</h3>
                <p class="text-muted text-center">Super Admin</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Detail Profil</h3></div>
            <div class="card-body">
                <strong><i class="fas fa-envelope mr-1"></i> Email</strong>
                <p class="text-muted">admin@weddingbook.test</p>
                <hr>
                <strong><i class="fas fa-phone mr-1"></i> Telepon</strong>
                <p class="text-muted">+62 812-3456-7890</p>
            </div>
        </div>
    </div>
</div>
@endsection
