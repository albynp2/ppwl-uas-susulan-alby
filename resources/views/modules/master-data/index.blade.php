@extends('layouts.admin')

@section('title', 'Master Data')

@section('content')
<div class="content-header px-0">
    <div class="container-fluid px-0">
        <h1 class="m-0">Master Data</h1>
        <small class="text-muted">Modul data referensi aplikasi</small>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-info"><i class="fas fa-map-marker-alt"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Venue</span>
                <span class="info-box-number">32</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-success"><i class="fas fa-concierge-bell"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Vendor</span>
                <span class="info-box-number">18</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-warning"><i class="fas fa-tags"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Package Category</span>
                <span class="info-box-number">9</span>
            </div>
        </div>
    </div>
</div>
@endsection
