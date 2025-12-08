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
    return ServiceRequest::with(['student', 'admin'])
        ->latest()
        ->get();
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
    /*
public function store(Request $request)
{

     return response()->json([
        'auth_user' => auth()->user(),
        'student_relation' => auth()->user()->student,
    ], 200);


    
    $validated = $request->validate([
        'title' => 'required|string',
        'details' => 'required|string',
        'appointment_datetime' => 'required|date',
    ]);

    // Convert ISO string to MySQL DATETIME
    $appointment = \Carbon\Carbon::parse($request->appointment_datetime)
                ->format('Y-m-d H:i:s');

    $user = $request->user();           // logged-in user
    $student = $user->student;          // related student row

    if (!$student) {
        return response()->json([
            'error' => 'Student profile not found for this user.'
        ], 400);
    }

    $serviceRequest = ServiceRequest::create([
        'title' => $validated['title'],
        'details' => $validated['details'],
        'appointment_datetime' => $appointment,
        'submitted_at' => now(),
        'student_id' => $student->id,   // <-- FIXED
        'admin_id' => null,



        
    ]

);

    return response()->json($serviceRequest, 201);
}*/

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string',
        'details' => 'required|string',
        'appointment_datetime' => 'required|date',
    ]);

    // Convert ISO string to MySQL DATETIME
    $appointment = \Carbon\Carbon::parse($request->appointment_datetime)
                ->format('Y-m-d H:i:s');

    $user = $request->user();           
    $student = $user->student;          

    if (!$student) {
        return response()->json([
            'error' => 'Student profile not found for this user.'
        ], 400);
    }

    $serviceRequest = ServiceRequest::create([
        'title' => $validated['title'],
        'details' => $validated['details'],
        'appointment_datetime' => $appointment,
        'submitted_at' => now(),
        'student_id' => $student->student_id,  // <-- FIXED HERE
        'admin_id' => null,
    ]);

    return response()->json($serviceRequest, 201);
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
