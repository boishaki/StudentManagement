<!DOCTYPE html>
<html>
<head>
    <title>University Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        /* JSON box styling */
        .json-box {
            background-color: #1e1e1e;
            color: #d4d4d4;
            font-family: "Courier New", monospace;
            padding: 20px;
            border-radius: 8px;
            overflow-x: auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            max-height: 300px;
        }
        .json-key { color: #9cdcfe; }
        .json-string { color: #ce9178; }
        .json-number { color: #b5cea8; }
        .json-boolean { color: #569cd6; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <!-- Brand -->
            <a class="navbar-brand text-white" href="{{ url('/') }}">University Management</a>

            <!-- Toggler (for mobile view) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="{{ url('/feature') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('student.index') }}">Student</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('teacher.index') }}">Teacher</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('course.index') }}">Courses</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('enrollment.index') }}">Enrollment</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('result.index') }}">Result</a></li>
                </ul>

                <!-- Search Form -->
                <form class="d-flex" action="{{ url('/search') }}" method="GET">
                    <input class="form-control me-2" type="search" name="query" placeholder="Search student...">
                    <button class="btn btn-light" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Page content -->
    <div class="container mt-4">
        @yield('content')

        <!-- JSON Preview Section -->
        <h3 class="mt-5">Sample JSON Data</h3>
        <div class="json-box" id="jsonBox"></div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JSON Highlighter Script -->
    <script>
        const data = {
            "university": "Green University",
            "students": [
                { "id": 1, "name": "Rahim", "department": "CSE", "cgpa": 3.75 },
                { "id": 2, "name": "Karim", "department": "EEE", "cgpa": 3.50 }
            ],
            "teachers": [
                { "id": 101, "name": "Dr. Hasan", "subject": "Database" },
                { "id": 102, "name": "Dr. Akter", "subject": "Algorithms" }
            ]
        };

        function syntaxHighlight(json) {
            if (typeof json != 'string') {
                json = JSON.stringify(json, undefined, 4);
            }
            return json.replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(?:\s*:)?|\b(true|false|null)\b|\b[0-9]+(?:\.[0-9]+)?\b)/g, function (match) {
                let cls = 'json-number';
                if (/^"/.test(match)) {
                    if (/:$/.test(match)) {
                        cls = 'json-key';
                    } else {
                        cls = 'json-string';
                    }
                } else if (/true|false/.test(match)) {
                    cls = 'json-boolean';
                }
                return '<span class="' + cls + '">' + match + '</span>';
            });
        }

        document.getElementById("jsonBox").innerHTML = syntaxHighlight(data);
    </script>
</body>
</html>
