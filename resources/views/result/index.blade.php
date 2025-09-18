@extends('layout')

@section('content')
<h2>Results List</h2>
<hr>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('result.create') }}" class="btn btn-primary mb-3">Add New Result</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Enrollment ID</th>
            <th>Grade</th>
            <th>Marks</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($results as $result)
        <tr>
            <td>{{ $result->id }}</td>
            <td>{{ $result->enrollment_id }}</td>
            <td>{{ $result->grade }}</td>
            <td>{{ $result->marks }}</td>
            <td>{{ $result->created_at->format('d-m-Y') }}</td>
            <td>{{ $result->updated_at->format('d-m-Y') }}</td>
            <td>
                <a href="{{ route('result.edit', $result->id) }}" class="btn btn-sm btn-warning">Edit</a>
                
                <form action="{{ route('result.destroy', $result->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure you want to delete this result?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" class="text-center">No results found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
