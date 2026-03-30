@extends('layouts.admin')

@section('title', 'Calendar')

@section('content')
<div class="content-header px-0">
    <div class="container-fluid px-0">
        <h1 class="m-0">Calendar</h1>
        <small class="text-muted">Modul jadwal event dan agenda tim</small>
    </div>
</div>

<div class="card card-outline card-warning">
    <div class="card-header"><h3 class="card-title">Agenda Terdekat</h3></div>
    <div class="card-body p-0">
        <ul class="todo-list" data-widget="todo-list">
            <li><span class="text">Meeting vendor dekorasi - 08:30</span></li>
            <li><span class="text">Final check venue - 13:00</span></li>
            <li><span class="text">Briefing tim event - 16:00</span></li>
        </ul>
    </div>
</div>
@endsection
