<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        return response()->json(
            Notification::with(['sender', 'receiver'])->get()
        );
    }

    public function show($id)
    {
        $notification = Notification::with(['sender', 'receiver'])->find($id);

        return $notification
            ? response()->json($notification)
            : response()->json(['error' => 'Notification not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sender_id' => 'required|exists:users,user_id',
            'receiver_id' => 'required|exists:users,user_id',
            'message' => 'required|string',
        ]);

        $notification = Notification::create($data);
        return response()->json($notification, 201);
    }

    public function update(Request $request, $id)
    {
        $notification = Notification::find($id);
        if (!$notification) return response()->json(['error' => 'Notification not found'], 404);

        $notification->update($request->only(['status']));
        return response()->json($notification);
    }

    public function destroy($id)
    {
        $notification = Notification::find($id);
        if (!$notification) return response()->json(['error' => 'Notification not found'], 404);

        $notification->delete();
        return response()->json(['message' => 'Notification deleted']);
    }
}
