<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Logo</th>
            <th>Website</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

     @php

    $i = 1;
    @endphp
    @forelse($companies as $company)
        <tr>
            <td>{{ $i++ }}</td>
            <td>{{ $company->name }}</td>
            <td>{{ $company->email }}</td>
            <td>
                @if($company->logo)
                    <img src="{{ asset('storage/'.$company->logo) }}" style="height:40px;">
                @else
                    <span class="text-muted">No Logo</span>
                @endif
            </td>
            <td>{{ $company->website }}</td>
            <td>
                <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-primary">Edit</a>
                <form action="{{ route('companies.destroy', $company) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">No companies found.</td>
        </tr>
    @endforelse
    </tbody>
</table>

{{ $companies->links() }}
