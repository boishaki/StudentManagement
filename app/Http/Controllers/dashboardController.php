<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Result;

class DashboardController extends Controller
{
    public function index() {
        $data = [
            'students' => Student::count(),
            'teachers' => Teacher::count(),
            'courses' => Course::count(),
            'enrollments' => Enrollment::count(),
            'results' => Result::count(),
        ];
        return view('dashboard', $data);
    }
}
