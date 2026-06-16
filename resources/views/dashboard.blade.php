@extends('layouts.app')

@section('content')

<h2 class="page-title mb-4">
    Dashboard
</h2>

<div class="row g-4">

    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <h6>Total Groups</h6>
                <h2>0</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <h6>Total Members</h6>
                <h2>0</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <h6>Agendas</h6>
                <h2>0</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-dashboard">
            <div class="card-body">
                <h6>Conflicts</h6>
                <h2>0</h2>
            </div>
        </div>
    </div>

</div>

<div class="card card-dashboard mt-4">
    <div class="card-body">
        <h5>Overview</h5>
        <p class="text-muted mb-0">
            Data masih kosong.
        </p>
    </div>
</div>

@endsection