<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        return response()->json(Event::with('tasks')->get());
    }

    public function show($id)
    {
        $event = Event::with(['tasks', 'attendances'])->find($id);
        return $event
            ? response()->json($event)
            : response()->json(['error' => 'Event not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_name' => 'required',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date',
            'location' => 'nullable',
        ]);

        $event = Event::create($data);
        return response()->json($event, 201);
    }

    public function update(Request $request, $id)
    {
        $event = Event::find($id);
        if (!$event) return response()->json(['error' => 'Event not found'], 404);

        $event->update($request->all());
        return response()->json($event);
    }

    public function destroy($id)
    {
        $event = Event::find($id);
        if (!$event) return response()->json(['error' => 'Event not found'], 404);

        $event->delete();
        return response()->json(['message' => 'Event deleted successfully']);
    }
}
