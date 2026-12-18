@extends('Admin.layouts.master')
@section('title', 'Dashboard')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-home"></i>
                </span> Dashboard
            </h3>
        </div>
        <div class="row">
            <div class="col-md-6 stretch-card grid-margin">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Welcome, {{ $user->name }}</h4>
                        <p class="card-description">Logged in as {{ ucfirst($user->role) }}.</p>
                        <p class="mb-0">Your tools will appear in the menu on the left as they are built.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection