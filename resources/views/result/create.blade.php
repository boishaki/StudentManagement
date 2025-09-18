@extends('layout')

@section('content')
<h2>Add Result</h2>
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

<form action="{{ route('result.store') }}" method="POST">
    @csrf

    <div class="form-group mb-3">
        <label>Enrollment</label>
        <select name="enrollment_id" class="form-control" required>
            <option value="">-- Select Enrollment --</option>
            @foreach($enrollments as $enrollment)
                <option value="{{ $enrollment->id }}" {{ old('enrollment_id') == $enrollment->id ? 'selected' : '' }}>
                    {{ $enrollment->id }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group mb-3">
        <label>Grade</label>
        <input type="text" name="grade" class="form-control" value="{{ old('grade') }}" required>
    </div>

    <div class="form-group mb-3">
        <label>Marks</label>
        <input type="number" name="marks" class="form-control" value="{{ old('marks') }}" required min="0" max="100">
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('result.index') }}" class="btn btn-secondary">Back to List</a>
</form>
@endsection
