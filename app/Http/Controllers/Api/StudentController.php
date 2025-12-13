<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json(Student::with('user')->get());
    }



    public function show($id)
    {
        $student = Student::with(['attendances', 'grades', 'serviceRequests'])->find($id);
        return $student
            ? response()->json($student)
            : response()->json(['error' => 'Student not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,user_id',
            'first_name' => 'required',
            'last_name' => 'required',
            'middle_initial' => 'nullable',
            'college_id' => 'required',
            'course' => 'required',
            'year_level' => 'required'
        ]);

        $student = Student::create($data);
        return response()->json($student, 201);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        if (!$student) return response()->json(['error' => 'Student not found'], 404);

        $student->update($request->all());
        return response()->json($student);
    }

    public function destroy($id)
    {
        $student = Student::find($id);
        if (!$student) return response()->json(['error' => 'Student not found'], 404);

        $student->delete();
        return response()->json(['message' => 'Student deleted successfully']);
    }
}
