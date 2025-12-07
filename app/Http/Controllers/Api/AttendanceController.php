<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        return response()->json(
            Attendance::with(['student', 'event'])->get()
        );
    }

    public function show($id)
    {
        $attendance = Attendance::with(['student', 'event'])->find($id);

        return $attendance
            ? response()->json($attendance)
            : response()->json(['error' => 'Attendance not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'event_id' => 'required|exists:events,event_id',
            'date' => 'required|date',
            'status' => 'required|in:Present,Absent,Excused',
        ]);

        $attendance = Attendance::create($data);
        return response()->json($attendance, 201);
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::find($id);
        if (!$attendance) return response()->json(['error' => 'Attendance not found'], 404);

        $attendance->update($request->only(['status', 'date']));
        return response()->json($attendance);
    }

    public function destroy($id)
    {
        $attendance = Attendance::find($id);
        if (!$attendance) return response()->json(['error' => 'Attendance not found'], 404);

        $attendance->delete();
        return response()->json(['message' => 'Attendance record deleted']);
    }
}
