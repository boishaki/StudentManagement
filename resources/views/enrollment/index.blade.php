@extends('layout')

@section('content')
<h2>Enrollments List</h2>
<hr>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('enrollment.create') }}" class="btn btn-primary mb-3">Add New Enrollment</a>

<!-- Filter -->
<form method="GET" action="{{ route('enrollment.index') }}" class="row g-3 mb-3">
    <div class="col-md-4">
        <select name="student_id" class="form-select">
            <option value="">-- All Students --</option>
            @foreach($students as $student)
                <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                    {{ $student->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <select name="course_id" class="form-select">
            <option value="">-- All Courses --</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                    {{ $course->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <button type="submit" class="btn btn-secondary">Filter</button>
        <a href="{{ route('enrollment.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Course</th>
            <th>Enrollment Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($enrollments as $enrollment)
        <tr>
            <td>{{ $enrollment->id }}</td>
            <td>{{ $enrollment->student->name ?? 'N/A' }}</td>
            <td>{{ $enrollment->course->name ?? 'N/A' }}</td>
            <td>{{ $enrollment->enrollment_date }}</td>
            <td>
                <a href="{{ route('enrollment.edit', $enrollment->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('enrollment.destroy', $enrollment->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this enrollment?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">No enrollments found</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
