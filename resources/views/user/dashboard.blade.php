<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Ishakiro Job Solution</title>

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .dashboard-stats .card {
            transition: transform .2s ease-in-out;
        }
        .dashboard-stats .card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <!-- Quick Register Button -->
            <li class="nav-item">
                <a class="btn btn-success btn-sm mr-3" href="{{ route('user.information.edit') }}">
                    <i class="fas fa-user-plus"></i> Complete Profile
                </a>
            </li>
            <!-- Logout -->
            <li class="nav-item">
                <a class="nav-link text-danger" href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('user.dashboard') }}" class="brand-link text-center">
            <span class="brand-text font-weight-bold">Ishakiro Jobs</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="info">
                    <a href="{{ route('profile.edit') }}" class="d-block text-white">
                        <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                    </a>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="{{ route('user.dashboard') }}" class="nav-link active">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        {{-- <a href="{{ route('jobs.index') }}" class="nav-link"> --}}
                            <i class="nav-icon fas fa-briefcase"></i>
                            <p>Job Listings</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('profile.edit') }}" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>Profile</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.information.edit') }}" class="nav-link">
                            <i class="nav-icon fas fa-user-edit"></i>
                            <p>Register Info</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1 class="text-primary">Welcome, {{ Auth::user()->name }}</h1>
                <p class="text-muted">Manage your profile and explore available jobs.</p>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">

                <!-- Dashboard Stats -->
                <div class="row dashboard-stats">
                    <div class="col-lg-4 col-md-6">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                {{-- <h3>{{ $jobs->count() }}</h3> --}}
                                <p>Available Jobs</p>
                            </div>
                            <div class="card-footer">
                                {{-- <a href="{{ route('jobs.index') }}" class="text-white"> --}}
                                    <i class="fas fa-arrow-circle-right"></i> View Jobs
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h3></h3>
                                <p>Your Applications</p>
                            </div>
                            <div class="card-footer">
                                <a href="#" class="text-white">
                                    <i class="fas fa-arrow-circle-right"></i> Track Applications
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h3></h3>
                                <p>Saved Jobs</p>
                            </div>
                            <div class="card-footer">
                                <a href="#" class="text-white">
                                    <i class="fas fa-arrow-circle-right"></i> View Saved
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Latest Job Listings -->
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title"><i class="fas fa-briefcase"></i> Latest Job Listings</h3>
                    </div>
                    <div class="card-body">
                        @if ($jobs->isEmpty())
                            <p class="text-muted">No jobs available at the moment.</p>
                        @else
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($jobs as $job)
                                        <tr>
                                            <td>{{ $job->title }}</td>
                                            <td>{{ Str::limit($job->description, 60) }}</td>
                                            <td>
                                                <a href="{{ route('jobs.show', $job->id) }}"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>

            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer text-center">
        <strong>Ishakiro Job Solution &copy; {{ date('Y') }}</strong> | All rights reserved.
    </footer>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
