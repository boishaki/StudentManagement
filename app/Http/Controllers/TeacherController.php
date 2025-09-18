<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    
    public function index() {
        $teachers = Teacher::all();
        return view('teacher.index', compact('teachers'));
    }

    // create form
    public function create() {
        return view('teacher.create');
    }

    // store teacher
    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'required',
            'department' => 'required|string|max:100',
        ]);

        Teacher::create($data);
        return redirect()->route('teacher.index')->with('success', 'Teacher added successfully');
    }

    // edit form
    public function edit(Teacher $teacher) {
        return view('teacher.edit', compact('teacher'));
    }

    // update teacher
    public function update(Request $request, Teacher $teacher) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'phone' => 'required',
            'department' => 'required|string|max:100',
        ]);

        $teacher->update($data);
        return redirect()->route('teacher.index')->with('success', 'Teacher updated successfully');
    }

    // delete teacher
    public function destroy(Teacher $teacher) {
        $teacher->delete();
        return redirect()->route('teacher.index')->with('success', 'Teacher deleted successfully');
    }
}
