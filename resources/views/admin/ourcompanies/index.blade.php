@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Our Companies</h2>
        <button class="btn btn-primary" id="btnAdd" data-bs-toggle="modal" data-bs-target="#companyModal">
            Add Company
        </button>
    </div>

    <table class="table table-striped table-bordered" id="ourCompaniesTable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Logo</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="companyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="companyForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="company_id" name="company_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Company</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="formAlerts"></div>

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Logo</label>
                        <input type="file" name="logo" id="logo" class="form-control">
                        <div id="logoPreview" class="mt-2"></div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" id="saveBtn">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- jQuery, Bootstrap, DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

<script>
$(function () {
    // CSRF token
    $.ajaxSetup({
        headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") }
    });

    // Init DataTable
    const table = $('#ourCompaniesTable').DataTable({
        ajax: "{{ route('admin.ourcompanies.index') }}",
        columns: [
            { data: 'name' },
            {
                data: 'logo',
                render: function (data) {
                    return data ? `<img src="/storage/${data}" width="40">` : '';
                },
                orderable: false,
                searchable: false
            },
            { data: 'description' },
            {
                data: 'id',
                render: function (id) {
                    return `
                        <button class="btn btn-sm btn-info editBtn" data-id="${id}">Edit</button>
                        <button class="btn btn-sm btn-danger deleteBtn" data-id="${id}">Delete</button>
                    `;
                },
                orderable: false,
                searchable: false
            }
        ]
    });

    // Add button
    $('#btnAdd').click(function () {
        $('#companyForm')[0].reset();
        $('#company_id').val('');
        $('#logoPreview').html('');
        $('#modalTitle').text('Add Company');
        $('#formAlerts').html('');
    });

    // Save (Create/Update)
    $('#companyForm').submit(function (e) {
        e.preventDefault();

        const id = $('#company_id').val();
        const url = id ? `/admin/ourcompanies/${id}` : "{{ route('admin.ourcompanies.store') }}";
        const method = id ? 'POST' : 'POST';
        const formData = new FormData(this);
        if (id) formData.append('_method', 'PUT');

        $.ajax({
            url: url,
            type: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function () {
                $('#companyModal').modal('hide');
                table.ajax.reload();
            },
            error: function (xhr) {
                let html = '<div class="alert alert-danger"><ul>';
                if (xhr.responseJSON?.errors) {
                    $.each(xhr.responseJSON.errors, function (k, v) {
                        html += `<li>${v[0]}</li>`;
                    });
                } else {
                    html += '<li>Something went wrong</li>';
                }
                html += '</ul></div>';
                $('#formAlerts').html(html);
            }
        });
    });

    // Edit
    $(document).on('click', '.editBtn', function () {
        const id = $(this).data('id');
        $.get(`/admin/ourcompanies/${id}/edit`, function (data) {
            $('#company_id').val(data.id);
            $('#name').val(data.name);
            $('#description').val(data.description);
            $('#logoPreview').html(data.logo ? `<img src="/storage/${data.logo}" width="80">` : '');
            $('#modalTitle').text('Edit Company');
            $('#formAlerts').html('');
            $('#companyModal').modal('show');
        });
    });

    // Delete
    $(document).on('click', '.deleteBtn', function () {
        if (!confirm('Are you sure?')) return;
        const id = $(this).data('id');
        $.post(`/admin/ourcompanies/${id}`, { _method: 'DELETE' })
            .done(function () {
                table.ajax.reload();
            });
    });
});
</script>
@endpush
