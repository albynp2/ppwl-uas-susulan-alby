@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="content-header px-0">
    <div class="container-fluid px-0">
        <h1 class="m-0">Reports</h1>
        <small class="text-muted">Modul laporan operasional dan keuangan</small>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-success">
            <div class="card-header"><h3 class="card-title">Booking Bulanan</h3></div>
            <div class="card-body">
                <div class="progress-group">Jan<div class="progress progress-sm"><div class="progress-bar bg-success" style="width: 65%"></div></div></div>
                <div class="progress-group">Feb<div class="progress progress-sm"><div class="progress-bar bg-success" style="width: 80%"></div></div></div>
                <div class="progress-group">Mar<div class="progress progress-sm"><div class="progress-bar bg-success" style="width: 55%"></div></div></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title">Revenue Overview</h3></div>
            <div class="card-body">
                <p class="mb-1">Target Tahun Ini</p>
                <h4 class="font-weight-bold">Rp 2.000.000.000</h4>
                <p class="mb-1 mt-3">Realisasi</p>
                <h4 class="font-weight-bold text-info">Rp 1.250.000.000</h4>
            </div>
        </div>
    </div>
</div>
@endsection
