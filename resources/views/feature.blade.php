@extends('dashboard')

@section('content')
  <div class="container card-container">
        <div class="row">
            <!-- Card 1 - Students -->
            <div class="col-md-4">
                <div class="card">
                    <img src="{{ asset('images/image2.jpg') }}" class="card-img-top" alt="Card 1">
                    <div class="card-body">
                        <h5 class="card-title">Students</h5>
                        <p class="card-text">Manage all student information efficiently and with ease.</p>
                        <a href="#" class="btn btn-primary">Add Student</a>
                    </div>
                </div>
            </div>

            <!-- Card 2 - Courses -->
            <div class="col-md-4">
                <div class="card">
                    <img src="{{ asset('images/image3.jpg') }}" class="card-img-top" alt="Card 2">
                    <div class="card-body">
                        <h5 class="card-title">Courses</h5>
                        <p class="card-text">Browse and manage courses offered by your organization.</p>
                        <a href="#" class="btn btn-primary">Add Course</a>
                    </div>
                </div>
            </div>

             <div class="col-md-4">
                <div class="card">
                    <img src="{{ asset('images/image4.jpg') }}" class="card-img-top" alt="Card 2">
                    <div class="card-body">
                        <h5 class="card-title">Result</h5>
                        <p class="card-text">Browse and manage courses offered by your organization.</p>
                        <a href="#" class="btn btn-primary">Result</a>
                    </div>
                </div>
            </div>
    
</div>
@endsection
