<!doctype html>
<html lang="en">
  <head>
    <title>University Management System</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    
    <style>
      /* Banner Image Styling */
      .banner {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                    url('https://images.unsplash.com/photo-1523050854058-8df90110c9d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center;
        background-size: cover;
        height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
      }

      /* Green Navbar */
      .navbar-custom {
        background-color: #28a745;
      }

      .navbar-custom .nav-link,
      .navbar-custom .navbar-brand {
        color: white;
      }

      .navbar-custom .nav-link:hover {
        color: #d4edda;
      }
    </style>
  </head>
  <body>
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg navbar-custom">
          <a class="navbar-brand" href="#">University Management</a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
              <li class="nav-item"><a class="nav-link" href="{{ url('/feature') }}">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ url('/student') }}">Student</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ url('/teacher') }}">Teacher</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ url('/course') }}">Courses</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ url('/enrollment') }}">Enrollment</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ url('/result') }}">Result</a></li>
            </ul>

            <!-- Contextual Search -->
            @if(Request::is('student*'))
            <form class="form-inline my-2 my-lg-0" action="{{ route('student.search') }}" method="GET">
                <input class="form-control mr-sm-2" type="text" name="student_id" placeholder="Enter Student ID" required>
                <button class="btn btn-outline-light my-2 my-sm-0" type="submit">Search</button>
            </form>
            @elseif(Request::is('teacher*'))
            <form class="form-inline my-2 my-lg-0" action="{{ route('teacher.search') }}" method="GET">
                <input class="form-control mr-sm-2" type="text" name="teacher_id" placeholder="Enter Teacher ID" required>
                <button class="btn btn-outline-light my-2 my-sm-0" type="submit">Search</button>
            </form>
            @endif

            <button class="btn btn-outline-primary my-2 my-sm-0 ml-2" type="submit">Login</button>
          </div>
        </nav>

        <!-- Banner Section -->
        <div class="banner">
          <h1>University System</h1>
          <div class="container text-center">
            <img src="{{ asset('images/image.png') }}" 
                 alt="University Banner" 
                 class="w-100 rounded shadow-lg"
                 style="height:400px; object-fit:cover;">
          </div>
        </div>

        @yield('content')
      </div>

      <!-- Optional JavaScript -->
      <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
  </body>
</html>
