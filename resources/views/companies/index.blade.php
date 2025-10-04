@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Companies</h4>

    
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createCompanyModal">Add Company</button>
</div>

<p>
    <a href="{{ route('admin.dashboard') }}">
        <i class="fa fa-home"></i> Dashboard
    </a>
</p>

<div id="companiesTable">
    @include('companies.table', ['companies' => $companies])
</div>

<!-- Create Modal -->
<div class="modal fade" id="createCompanyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="companyCreateForm" class="modal-content" method="POST" enctype="multipart/form-data" action="{{ route('companies.store') }}">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title">Create Company</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-2">
                <label>Name</label>
                <input name="name" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Email</label>
                <input name="email" type="email" class="form-control">
            </div>
            <div class="mb-2">
                <label>Website</label>
                <input name="website" class="form-control">
            </div>
            <div class="mb-2">
                <label>Logo (jpg/png)</label>
                <input name="logo" type="file" accept=".jpg,.jpeg,.png" class="form-control">
            </div>
            <div class="mb-2">
                <label>Password (for company login)</label>
                <input name="password" type="password" class="form-control" required>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" type="submit">Create</button>
        </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>

document.getElementById('employeeCreateForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    try {
        const resp = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        if (!resp.ok) throw new Error('Network response was not ok');

        const html = await resp.text();
        document.getElementById('employeesTable').innerHTML = html;

        // Hide modal
        const modalEl = document.getElementById('createEmployeeModal');
        bootstrap.Modal.getInstance(modalEl)?.hide();

        form.reset();
    } catch (err) {
        console.error(err);
        alert('Error creating company. Check console.');
    }
});
</script>
@endpush
