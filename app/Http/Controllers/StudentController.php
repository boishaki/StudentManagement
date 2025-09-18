<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
        $students = Student::all();
        return view('student.index', compact('students'));
    }

    public function create() {
        return view('student.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required',
            
        ]);

        Student::create($data);
        return redirect()->route('student.index')->with('success', 'Student added successfully');
    }

    public function edit(Student $student) {
        return view('student.edit', compact('student'));
    }

    public function update(Request $request, Student $student) {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required',
        ]);

        $student->update($data);
        return redirect()->route('student.index')->with('success', 'Student updated successfully');
    }

    public function destroy(Student $student) {
        $student->delete();
        return redirect()->route('student.index')->with('success', 'Student deleted successfully');
    }
   



}
