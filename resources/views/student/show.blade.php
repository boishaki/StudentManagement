@extends('layouts.app')  <!-- আপনার মূল layout যেটা navbar ও banner আছে -->

@section('content')
<div class="container mt-5">
    @if($student)
        <div class="card shadow-lg">
            <div class="card-header bg-success text-white">
                <h3>Student Details</h3>
            </div>
            <div class="card-body">
                <p><strong>ID:</strong> {{ $student->id }}</p>
                <p><strong>Name:</strong> {{ $student->name }}</p>
                <p><strong>Email:</strong> {{ $student->email }}</p>
                <p><strong>Phone:</strong> {{ $student->phone ?? 'N/A' }}</p>
                <p><strong>Course:</strong> {{ $student->course->name ?? 'N/A' }}</p>
                <p><strong>Address:</strong> {{ $student->address ?? 'N/A' }}</p>
                <!-- অন্য details চাইলে এখানে যোগ করুন -->
            </div>
        </div>
    @else
        <div class="alert alert-danger">
            Student not found.
        </div>
    @endif
</div>
@endsection
