@extends('layout')

@section('content')
<h2>Edit Enrollment</h2>
<hr>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('enrollment.update', $enrollment->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group mb-3">
        <label for="student_id">Student</label>
        <select name="student_id" id="student_id" class="form-select" required>
            <option value="">-- Select Student --</option>
            @foreach($students as $student)
                <option value="{{ $student->id }}" {{ old('student_id', $enrollment->student_id) == $student->id ? 'selected' : '' }}>
                    {{ $student->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group mb-3">
        <label for="course_id">Course</label>
        <select name="course_id" id="course_id" class="form-select" required>
            <option value="">-- Select Course --</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ old('course_id', $enrollment->course_id) == $course->id ? 'selected' : '' }}>
                    {{ $course->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- ✅ New Type Dropdown -->
    <div class="form-group mb-3">
        <label for="type">Type</label>
        <select name="type" id="type" class="form-select" required>
            <option value="Regular" {{ old('type', $enrollment->type) == 'Regular' ? 'selected' : '' }}>Regular</option>
            <option value="Recourse" {{ old('type', $enrollment->type) == 'Recourse' ? 'selected' : '' }}>Recourse</option>
            <option value="Retake" {{ old('type', $enrollment->type) == 'Retake' ? 'selected' : '' }}>Retake</option>
        </select>
    </div>

    <div class="form-group mb-3">
        <label for="enrollment_date">Enrollment Date</label>
        <input type="date" name="enrollment_date" id="enrollment_date" class="form-control" value="{{ old('enrollment_date', $enrollment->enrollment_date) }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Enrollment</button>
    <a href="{{ route('enrollment.index') }}" class="btn btn-secondary">Back to List</a>
</form>
@endsection
