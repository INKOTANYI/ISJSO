@extends('layouts.admin')

@section('title', 'Manage Users')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Manage Users</h3>

    <div class="card shadow">
        <div class="card-body">
            
            {{-- 🔍 Global Search + Export --}}
            <div class="d-flex flex-wrap justify-content-between mb-3">
                <div class="input-group w-50 mb-2">
                    <input type="text" id="globalSearch" 
                           class="form-control" 
                           placeholder="🔍 Type to search users...">
                    <div class="input-group-append">
                        <span class="input-group-text" id="searchLoading" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i>
                        </span>
                    </div>
                </div>
                <div id="exportButtons" class="mb-2"></div>
            </div>

            <div class="table-responsive">
                <table id="usersTable" class="table table-hover table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Name (Login)</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Address</th>
                            <th>Gender</th>
                            <th>Date of Birth</th>
                            <th>Province</th>
                            <th>District</th>
                            <th>Sector</th>
                            <th>Department</th>
                            <th>Graduation Date</th>
                            <th>Experience Years</th>
                            <th>CV</th>
                            <th>Degree</th>
                            <th>NIDA/Passport</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '-' }}</td>
                                <td>
                                    @if($user->role === 'admin')
                                        <span class="badge bg-danger">Admin</span>
                                    @else
                                        <span class="badge bg-primary">User</span>
                                    @endif
                                </td>
                                <td>{{ $user->information?->fname ?? '-' }}</td>
                                <td>{{ $user->information?->lname ?? '-' }}</td>
                                <td>{{ $user->information?->address ?? '-' }}</td>
                                <td>{{ $user->information?->gender ?? '-' }}</td>
                                <td>{{ $user->information?->date_of_birth?->format('Y-m-d') ?? '-' }}</td>
                                <td>{{ $user->information?->province?->name ?? '-' }}</td>
                                <td>{{ $user->information?->district?->name ?? '-' }}</td>
                                <td>{{ $user->information?->sector?->name ?? '-' }}</td>
                                <td>{{ $user->information?->department?->name ?? '-' }}</td>
                                <td>{{ $user->information?->graduation_date?->format('Y-m-d') ?? '-' }}</td>
                                <td>{{ $user->information?->experience_years ?? '-' }}</td>
                                <td>
                                    @if($user->information?->cv_path)
                                        <a href="{{ asset('storage/' . $user->information->cv_path) }}" 
                                           class="btn btn-sm btn-outline-primary"
                                           target="_blank" download>
                                           <i class="fas fa-file-pdf"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->information?->degree_path)
                                        <a href="{{ asset('storage/' . $user->information->degree_path) }}" 
                                           class="btn btn-sm btn-outline-success"
                                           target="_blank" download>
                                           <i class="fas fa-graduation-cap"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->information?->nida_or_passport_path)
                                        <a href="{{ asset('storage/' . $user->information->nida_or_passport_path) }}" 
                                           class="btn btn-sm btn-outline-dark"
                                           target="_blank" download>
                                           <i class="fas fa-id-card"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    {{-- FontAwesome --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

    {{-- DataTables + Export --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

    <script>
        $(document).ready(function() {
            let table = $('#usersTable').DataTable({
                dom: 'rtip', // no default search box
                buttons: [
                    { extend: 'copy', className: 'btn btn-sm btn-secondary' },
                    { extend: 'csv', className: 'btn btn-sm btn-success' },
                    { extend: 'excel', className: 'btn btn-sm btn-primary' },
                    { extend: 'pdf', className: 'btn btn-sm btn-danger' },
                    { extend: 'print', className: 'btn btn-sm btn-info' }
                ],
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                order: [[0, 'asc']],
                responsive: true
            });

            // attach export buttons
            table.buttons().container().appendTo('#exportButtons');

            // 🔍 Smooth auto-search with debounce
            let searchTimeout;
            $('#globalSearch').on('input', function() {
                clearTimeout(searchTimeout);
                $('#searchLoading').show();
                searchTimeout = setTimeout(() => {
                    table.search(this.value).draw();
                    $('#searchLoading').hide();
                }, 300); // 300ms debounce for smooth performance
            });
        });
    </script>
@endsection