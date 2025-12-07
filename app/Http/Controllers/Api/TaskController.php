<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        return response()->json(Task::with(['serviceRequest', 'event'])->get());
    }

    public function show($id)
    {
        $task = Task::with(['serviceRequest', 'event', 'grades'])->find($id);

        return $task
            ? response()->json($task)
            : response()->json(['error' => 'Task not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'service_request_id' => 'nullable|exists:service_requests,service_request_id',
            'event_id' => 'nullable|exists:events,event_id',
            'task_name' => 'required|string|max:150',
            'status' => 'required|in:Pending,Ongoing,Completed',
        ]);

        $task = Task::create($data);
        return response()->json($task, 201);
    }

    public function update(Request $request, $id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json(['error' => 'Task not found'], 404);

        $task->update($request->only(['task_name', 'status']));
        return response()->json($task);
    }

    public function destroy($id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json(['error' => 'Task not found'], 404);

        $task->delete();
        return response()->json(['message' => 'Task deleted']);
    }
}
