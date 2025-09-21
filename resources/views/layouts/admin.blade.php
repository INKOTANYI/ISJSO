{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - Job Portal')</title>

    <!-- Fonts / icons / adminlte -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">

    <style>
        body { font-family: 'Source Sans Pro', sans-serif; background:#f4f6f9; }
        .info-box { border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.06); }
        .info-box-icon { border-radius:12px 0 0 12px; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
            <li class="nav-item d-none d-sm-inline-block"><a href="{{ url('/') }}" class="nav-link">Home</a></li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#"><i class="far fa-user"></i> {{ Auth::user()->name }}</a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user-edit mr-2"></i> Edit Profile</a>
                    <a class="dropdown-item logout-link" href="#"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">@csrf</form>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link"><span class="brand-text font-weight-light">Job Portal Admin</span></a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="info"><a href="{{ route('profile.edit') }}" class="d-block">{{ Auth::user()->name }}</a></div>
            </div>

            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.users.index') }}" class="nav-link {{ Route::is('admin.users.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i><p>Manage Users</p>
                        </a>
                    </li>

                    <!-- other admin links omitted for now to avoid route errors -->
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content wrapper -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid"><div class="row mb-2"><div class="col-sm-6"><h1 class="m-0">@yield('title')</h1></div></div></div>
        </section>

        <section class="content"><div class="container-fluid">@yield('content')</div></section>
    </div>

    <footer class="main-footer"><strong>Job Portal © {{ date('Y') }}</strong></footer>
</div>

<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.logout-link').forEach(link=>{
    link.addEventListener('click', function(e){
        e.preventDefault();
        Swal.fire({
            title: 'Logout?',
            icon: 'question',
            showCancelButton: true
        }).then(res=>{ if(res.isConfirmed) document.getElementById('logout-form').submit(); });
    });
});
</script>
</body>
</html>
