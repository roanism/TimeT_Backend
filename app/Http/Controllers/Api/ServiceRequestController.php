<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    // GET all service requests
    public function index()
    {
        return response()->json(
            ServiceRequest::with(['student', 'admin'])->get()
        );
    }

    // GET single service request
    public function show($id)
    {
        $req = ServiceRequest::with(['student', 'admin'])->find($id);

        return $req
            ? response()->json($req)
            : response()->json(['error' => 'Request not found'], 404);
    }

    // CREATE a new service request (used by the student)
 public function store(Request $request)
{
    $user = $request->user();

    // Ensure the authenticated user is a student
    if (!$user || !$user->student) {
        return response()->json([
            'message' => 'This account is not linked to a student profile.'
        ], 403);
    }

    // Validate the request
    $validated = $request->validate([
        'title'                => 'required|string|max:255',
        'details'              => 'required|string',
        'appointment_datetime' => 'required|date',
        'submitted_at'         => 'nullable|date',
    ]);

    // Attach student_id automatically
    $validated['student_id'] = $user->student->student_id;
    $validated['admin_id'] = null;

    // Create the request
    $serviceRequest = ServiceRequest::create($validated);

    return response()->json([
        'message' => 'Service request created successfully.',
        'data' => $serviceRequest
    ], 201);
}



    // UPDATE existing request
    public function update(Request $request, $id)
    {
        $req = ServiceRequest::find($id);
        if (!$req) {
            return response()->json(['error' => 'Request not found'], 404);
        }

        $req->update($request->only([
            'title',
            'details',
            'status',
            'admin_id',
            'appointment_datetime'
        ]));

        return response()->json($req);
    }

    // DELETE request
    public function destroy($id)
    {
        $req = ServiceRequest::find($id);
        if (!$req) {
            return response()->json(['error' => 'Request not found'], 404);
        }

        $req->delete();

        return response()->json(['message' => 'Service request deleted']);
    }
}
