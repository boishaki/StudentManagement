<!DOCTYPE html>
<html>
<head>
    <title>University Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .sidebar {
            height: 100vh;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background: #198754; /* Bootstrap success color */
            padding-top: 20px;
        }
        .sidebar a {
            color: #fff;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: #157347; /* darker green */
            border-radius: 8px;
        }
        .sidebar .brand {
            font-size: 20px;
            font-weight: bold;
            padding: 15px 20px;
            margin-bottom: 20px;
            display: block;
            background: #14532d;
            border-radius: 8px;
        }
        .content {
            margin-left: 260px;
            padding: 20px;
        }
        .search-box {
            margin: 15px;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="{{ url('/') }}" class="brand">University Management</a>
        <a href="{{ url('/feature') }}">🏠 Home</a>
        <a href="{{ route('student.index') }}">🎓 Student</a>
        <a href="{{ route('teacher.index') }}">👨‍🏫 Teacher</a>
        <a href="{{ route('course.index') }}">📚 Course</a>
        <a href="{{ route('enrollment.index') }}">📝 Enrollment</a>
        <a href="{{ route('result.index') }}">📊 Result</a>
        
        <!-- Search Form -->
        <form class="search-box" action="{{ url('/search') }}" method="GET">
            <input class="form-control mb-2" type="search" name="query" placeholder="Search student...">
            <button class="btn btn-light w-100" type="submit">Search</button>
        </form>
    </div>

    <!-- Page content -->
    <div class="content">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
