<table class="table table-striped">
    <thead>
        <tr><th>#</th><th>Name</th><th>Company</th><th>Email</th><th>Phone</th>
        <!-- <th>Resume</th> -->
        <th>Actions</th></tr>
    </thead>
    <tbody>

    @php

    $i = 1;
    @endphp
    @foreach($employees as $emp)
        <tr>
            <td>{{ $i++ }}</td>
            <td>{{ $emp->first_name }} {{ $emp->last_name }}</td>
            <td>{{ $emp->company?->name }}</td>
            <td>{{ $emp->email }}</td>
            <td>{{ $emp->phone }}</td>
            <!-- <td>
                @if($emp->resume)
<a href="{{ asset('storage/'.$emp->resume) }}" target="_blank" download>Download</a>
                @endif
            </td> -->
            <td>
                <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-primary">Edit</a>
                <form action="{{ route('employees.destroy', $emp) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{ $employees->links() }}
