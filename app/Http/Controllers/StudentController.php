<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json(Student::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'age'             => 'required|integer',
            'state_of_origin' => 'required|string|max:255',
            'class'           => 'required|string|max:100',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student created successfully',
            'data'    => $student,
        ], 201);
    }

    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        return response()->json($student);
    }

    public function updateStudent(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        $validated = $request->validate([
            'name'            => 'sometimes|required|string|max:255',
            'age'             => 'sometimes|required|integer',
            'state_of_origin' => 'sometimes|required|string|max:255',
            'class'           => 'sometimes|required|string|max:100',
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student updated successfully',
            'data'    => $student,
        ]);
    }

    public function deleteStudent($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        $student->delete();

        return response()->json(['message' => 'Student deleted successfully']);
    }
}
