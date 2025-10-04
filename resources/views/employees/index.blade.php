@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Employees</h4>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createEmployeeModal">Add Employee</button>
</div>

<p>
    <a href="{{ route('admin.dashboard') }}">
        <i class="fa fa-home"></i> Dashboard
    </a>
</p>


<div id="employeesTable">
    @include('employees.table', ['employees' => $employees])
</div>

<!-- Create Employee Modal -->
<div class="modal fade" id="createEmployeeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="employeeCreateForm" class="modal-content" method="POST" enctype="multipart/form-data" action="{{ route('employees.store') }}">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title">Create Employee</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-2">
                <label>First name</label>
                <input name="first_name" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Last name</label>
                <input name="last_name" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Company</label>
                <select name="company_id" class="form-select">
                    <option value="">-- none --</option>
                    @foreach(\App\Models\Company::all() as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-2">
                <label>Email</label>
                <input name="email" type="email" class="form-control">
            </div>
            <div class="mb-2">
                <label>Phone</label>
                <input name="phone" class="form-control">
            </div>
            <div class="mb-2">
                <label>Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Resume (PDF)</label>
                <input name="resume" type="file" accept=".pdf" class="form-control">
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
    const action = form.action;
    const formData = new FormData(form);

    const resp = await fetch(action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    });

    if (resp.ok) {
        const html = await resp.text();
        document.getElementById('employeesTable').innerHTML = html;

        // safely hide the modal
        const modalEl = document.getElementById('createEmployeeModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.hide();

        form.reset();
    } else {
        alert('Error creating employee');
    }
});


document.addEventListener('click', function(e){
    if(e.target.tagName === 'A' && e.target.closest('#employeesTable')) {
        const href = e.target.getAttribute('href');
        if (href) {
            e.preventDefault();
            fetch(href, {headers: {'X-Requested-With': 'XMLHttpRequest'}})
                .then(r => r.text())
                .then(html => document.getElementById('employeesTable').innerHTML = html);
        }
    }
});
</script>
@endpush
