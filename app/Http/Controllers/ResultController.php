<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $results = Result::with('enrollment')->get();
        return view('result.index', compact('results'));
    }

    public function create()
    {
        $enrollments = Enrollment::all();
        return view('result.create', compact('enrollments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id',
            'grade' => 'required|string|max:5',
            'marks' => 'required|integer|min:0|max:100',
        ]);

        Result::create($request->all());

        return redirect()->route('result.index')->with('success', 'Result created successfully.');
    }

    public function show(Result $result)
    {
        return view('result.show', compact('result'));
    }

    public function edit(Result $result)
    {
        $enrollments = Enrollment::all();
        return view('result.edit', compact('result', 'enrollments'));
    }

    public function update(Request $request, Result $result)
    {
        $request->validate([
            'enrollment_id' => 'required|exists:enrollments,id',
            'grade' => 'required|string|max:5',
            'marks' => 'required|integer|min:0|max:100',
        ]);

        $result->update($request->all());

        return redirect()->route('result.index')->with('success', 'Result updated successfully.');
    }

    public function destroy(Result $result)
    {
        $result->delete();
        return redirect()->route('result.index')->with('success', 'Result deleted successfully.');
    }
}
