<!doctype html>
<html lang="en">
  <head>
    <title>University Management System</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    
    <!-- FontAwesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
      /* Sidebar styling */
      .sidebar {
        height: 100vh;
        width: 220px;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #19044aff;
        padding-top: 20px;
        box-shadow: 2px 0px 10px rgba(0,0,0,0.3);
      }
      .sidebar a {
        padding: 12px 20px;
        text-decoration: none;
        font-size: 16px;
        color: white;
        display: block;
        transition: 0.3s;
        border-radius: 8px;
        margin: 4px 10px;
      }
      .sidebar a:hover {
        background-color: #08043bff;
        color: #d4edda;
      }
      .sidebar .brand {
        font-size: 20px;
        font-weight: bold;
        color: white;
        text-align: center;
        margin-bottom: 20px;
        display: block;
      }

      /* Content area */
      .content {
        margin-left: 240px; /* sidebar width + spacing */
        padding: 20px;
      }

      /* Banner Image */
      .banner img {
        width: 100%;
        height: 460px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.4);
      }

      /* Cards styling */
      .card h3 {
        font-size: 24px;
        font-weight: bold;
      }
      .card p {
        font-size: 14px;
      }
    </style>
  </head>
  <body>
      <!-- Sidebar -->
      <div class="sidebar">
        <span class="brand">University Management</span>
        <a href="{{ route('dashboard') }}">Home</a>
        <a href="{{ url('/student') }}">Student</a>
        <a href="{{ url('/teacher') }}">Teacher</a>
        <a href="{{ url('/course') }}">Course</a>
        <a href="{{ url('/enrollment') }}">Enrollment</a>
        <a href="{{ url('/result') }}">Result</a>
        <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>


        <!-- Contextual Search -->
        @if(Request::is('student*'))
        <form class="p-2" action="{{ route('student.search') }}" method="GET">
          <input class="form-control mb-2" type="text" name="student_id" placeholder="Enter Student ID" required>
          <button class="btn btn-light btn-sm btn-block" type="submit">Search</button>
        </form>
        @elseif(Request::is('teacher*'))
        <form class="p-2" action="{{ route('teacher.search') }}" method="GET">
          <input class="form-control mb-2" type="text" name="teacher_id" placeholder="Enter Teacher ID" required>
          <button class="btn btn-light btn-sm btn-block" type="submit">Search</button>
        </form>
        @endif

      </div>

      <!-- Main Content -->
      <div class="content">
        <!-- Banner Section -->
        <div class="banner mb-3">
          <img src="{{ asset('images/image5.jpg') }}" alt="University Banner">
        </div>

        <!-- Dashboard Cards -->
        <div class="row text-white">
          <!-- Student Card -->
          <div class="col-md-3 mb-3">
            <div class="card bg-primary shadow-sm rounded">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <i class="fas fa-user-graduate fa-2x mr-3"></i>
                  <div>
                    <h3 class="mb-0">{{ $students }}</h3>
                    <p class="mb-0">Students</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Teacher Card -->
          <div class="col-md-3 mb-3">
            <div class="card bg-success shadow-sm rounded">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <i class="fas fa-chalkboard-teacher fa-2x mr-3"></i>
                  <div>
                    <h3 class="mb-0">{{ $teachers }}</h3>
                    <p class="mb-0">Teachers</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Courses Card -->
          <div class="col-md-3 mb-3">
            <div class="card bg-warning shadow-sm rounded">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <i class="fas fa-book fa-2x mr-3"></i>
                  <div>
                    <h3 class="mb-0">{{ $courses }}</h3>
                    <p class="mb-0">Courses</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Enrollment Card -->
          <div class="col-md-3 mb-3">
            <div class="card bg-danger shadow-sm rounded">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <i class="fas fa-clipboard-list fa-2x mr-3"></i>
                  <div>
                    <h3 class="mb-0">{{ $enrollments }}</h3>
                    <p class="mb-0">Enrollments</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Result Card -->
          <div class="col-md-3 mb-3">
            <div class="card bg-info shadow-sm rounded">
              <div class="card-body">
                <div class="d-flex align-items-center">
                  <i class="fas fa-award fa-2x mr-3"></i>
                  <div>
                    <h3 class="mb-0">{{ $results }}</h3>
                    <p class="mb-0">Results</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          

        </div>
      </div>

      <!-- Bootstrap JS -->
      <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
  </body>
</html>
