{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col">
            <h1 class="h3">Admin Dashboard</h1>
            <p class="text-muted">Quick overview — Manage one card at a time.</p>
        </div>
    </div>

    <div class="row">
        <!-- Manage Users card -->
        <div class="col-md-4 col-sm-6">
            <div class="info-box bg-info">
                <span class="info-box-icon"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Registered Users</span>
                    <span class="info-box-number">{{ $totalUsers ?? 0 }}</span>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light mt-2">Manage Users</a>
                </div>
            </div>
        </div>

        <!-- Placeholder for future cards -->
        <div class="col-md-4 col-sm-6">
            <div class="info-box bg-secondary">
                <span class="info-box-icon"><i class="fas fa-tools"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Coming Next</span>
                    <span class="info-box-number">—</span>
                    <span class="d-block text-muted mt-2">Jobs / Companies will be added later</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent activity simplified -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Recent activity (today)</h3>
        </div>
        <div class="card-body">
            <ul>
                <li>New users today: {{ $newUsersToday ?? 0 }}</li>
                <li>Applications today: {{ $applicationsToday ?? 0 }}</li>
            </ul>
        </div>
    </div>
</div>
@endsection
