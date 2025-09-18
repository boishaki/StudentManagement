@extends('layout')

@section('content')
<h2>Edit Teacher</h2>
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

<form action="{{ route('teacher.update', $teacher->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->name) }}" required>
    </div>

    <div class="form-group mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $teacher->email) }}" required>
    </div>

    <div class="form-group mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}" required>
    </div>
    
    <div class="form-group mb-3">
        <label>Department</label>
        <input type="text" name="department" class="form-control" value="{{ old('department', $teacher->department) }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('teacher.index') }}" class="btn btn-secondary">Back to List</a>
</form>
@endsection
