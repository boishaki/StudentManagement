<!DOCTYPE html>
<html>
<head>
    <title>University Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">University Management</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/feature') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('student.index') }}">Student</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('teacher.index') }}">Teacher</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('course.index') }}">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('enrollment.index') }}">Enrollment</a></li>
                             <li class="nav-item"><a class="nav-link" href="{{ route('result.index') }}">Result</a></li>
                </ul>
                <form class="d-flex" action="{{ url('/search') }}" method="GET">
                    <input class="form-control me-2" type="search" name="query" placeholder="Search">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Page content -->
    <div class="container mt-4">
        @yield('content')
    </div>

</body>
</html>
