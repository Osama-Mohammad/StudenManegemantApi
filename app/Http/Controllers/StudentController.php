<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json([
            'students' => Student::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:50',
            'age' => 'required|numeric',
            'grade' => 'required|numeric',
        ]);
        $student = Student::create([
            'name' => $validated['name'],
            'age' => $validated['age'],
            'grade' => $validated['grade']
        ]);

        return response()->json([
            'success' => 'Created Student Successfully',
            'student' => $student
        ], 201);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:50',
            'age' => 'required|numeric',
            'grade' => 'required|numeric',
        ]);
        $student = Student::findOrFail($request->studentId);
        $student->update($validated);
        return response()->json([
            'success' => 'Updated Student Successfully',
            'student' => $student
        ]);
    }

    public function delete(Request $request)
    {
        $student = Student::findOrFail($request->studentId);
        $student->delete();
        return response()->json([
            'success' => 'deleted Student Successfully'
        ]);
    }
}
