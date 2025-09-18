@extends('layout')

@section('content')
<h2>Add Student</h2>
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

<form action="{{ route('student.store') }}" method="POST">
    @csrf
    <div class="form-group mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <div class="form-group mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
    </div>

    <div class="form-group mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
    </div>



    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('student.index') }}" class="btn btn-secondary">Back to List</a>
</form>
@endsection
