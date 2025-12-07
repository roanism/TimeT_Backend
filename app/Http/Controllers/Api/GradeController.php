<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        return response()->json(Grade::with(['student', 'task'])->get());
    }

    public function show($id)
    {
        $grade = Grade::with(['student', 'task'])->find($id);

        return $grade
            ? response()->json($grade)
            : response()->json(['error' => 'Grade not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'task_id' => 'required|exists:tasks,task_id',
            'score' => 'nullable|numeric|min:0|max:100',
            'remarks' => 'nullable|string',
        ]);

        $grade = Grade::create($data);
        return response()->json($grade, 201);
    }

    public function update(Request $request, $id)
    {
        $grade = Grade::find($id);
        if (!$grade) return response()->json(['error' => 'Grade not found'], 404);

        $grade->update($request->only(['score', 'remarks']));
        return response()->json($grade);
    }

    public function destroy($id)
    {
        $grade = Grade::find($id);
        if (!$grade) return response()->json(['error' => 'Grade not found'], 404);

        $grade->delete();
        return response()->json(['message' => 'Grade deleted']);
    }
}
