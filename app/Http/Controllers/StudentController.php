<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET /api/students
    public function index()
    {
        return Student::all();
    }

    // POST /api/students
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required',
            'email'  => 'required|email|unique:students',
            'course' => 'required',
        ]);

        return Student::create($request->all());
    }

    // GET /api/students/{id}
    public function show(Student $student)
    {
        return $student;
    }

    // PUT /api/students/{id}
    public function update(Request $request, Student $student)
    {
        $student->update($request->all());
        return $student;
    }

    // DELETE /api/students/{id}
    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}