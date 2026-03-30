@extends('layouts.admin')

@section('title', 'Transactions')

@section('content')
<div class="content-header px-0">
    <div class="container-fluid px-0">
        <h1 class="m-0">Transactions</h1>
        <small class="text-muted">Modul transaksi booking dan pembayaran</small>
    </div>
</div>

<div class="card card-outline card-primary">
    <div class="card-header"><h3 class="card-title">Ringkasan Transaksi</h3></div>
    <div class="card-body table-responsive p-0">
        <table class="table table-striped">
            <thead>
            <tr>
                <th>Kode</th>
                <th>Customer</th>
                <th>Tanggal Acara</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>TRX-001</td>
                <td>Andi & Sari</td>
                <td>2026-05-20</td>
                <td>Rp 45.000.000</td>
                <td><span class="badge badge-success">Paid</span></td>
            </tr>
            <tr>
                <td>TRX-002</td>
                <td>Bima & Wulan</td>
                <td>2026-06-11</td>
                <td>Rp 30.000.000</td>
                <td><span class="badge badge-warning">DP</span></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
