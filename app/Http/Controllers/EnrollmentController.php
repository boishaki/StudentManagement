<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::all();
        $courses = Course::all();

        $query = Enrollment::query();

        // Filter by student, course, and type
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $enrollments = $query->with(['student', 'course'])->get();

        return view('enrollment.index', compact('enrollments', 'students', 'courses'));
    }

    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('enrollment.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'type' => 'required|in:Regular,Recourse,Retake',
            'enrollment_date' => 'required|date',
        ]);

        Enrollment::create($request->all());

        return redirect()->route('enrollment.index')->with('success', 'Enrollment added successfully!');
    }

    public function edit(Enrollment $enrollment)
    {
        $students = Student::all();
        $courses = Course::all();
        return view('enrollment.edit', compact('enrollment', 'students', 'courses'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'type' => 'required|in:Regular,Recourse,Retake',
            'enrollment_date' => 'required|date',
        ]);

        $enrollment->update($request->all());

        return redirect()->route('enrollment.index')->with('success', 'Enrollment updated successfully!');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('enrollment.index')->with('success', 'Enrollment deleted successfully!');
    }
}
