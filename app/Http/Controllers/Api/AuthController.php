<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\Admin;




class AuthController extends Controller
{
    // REGISTER
/*
public function register(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role' => 'required|in:admin,student',
        'name' => 'nullable|string'
    ]);

    // Create User
    $user = User::create([
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'role' => $validated['role'],
    ]);

    // If STUDENT → Create student record
    if ($validated['role'] === 'student') {
        $student = Student::create([
            'user_id' => $user->user_id,
            'name' => $validated['name'] ?? '',
            'email' => $user->email,
        ]);
    }

    // If ADMIN → Create admin profile
    if ($validated['role'] === 'admin') {
        $admin = Admin::create([
            'user_id' => $user->user_id,
            'name' => $validated['name'] ?? '',
            'email' => $user->email,
        ]);
    }

    // Issue token
    $token = $user->createToken('token_auth')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token
    ], 201);
}
*/
public function register(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'role' => 'required|in:admin,student',
        'name' => 'nullable|string',

        // Optional student fields
        'contact_number' => 'nullable|string|max:50',
        'course' => 'nullable|string|max:255',
        'year' => 'nullable|string|max:50',
        'program' => 'nullable|string|max:255',
        'address' => 'nullable|string|max:255',
    ]);

    // Create User
    $user = User::create([
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'role' => $validated['role'],
        'name' => $validated['name'] ?? null,
    ]);

    // If STUDENT → Create student profile
    if ($validated['role'] === 'student') {
        Student::create([
            'user_id' => $user->user_id,
            'name' => $validated['name'] ?? '',
            'email' => $user->email,
            'contact_number' => $validated['contact_number'] ?? null,
            'course' => $validated['course'] ?? null,
            'year' => $validated['year'] ?? null,
            'program' => $validated['program'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);
    }

    // If ADMIN → Create admin profile
    if ($validated['role'] === 'admin') {
        Admin::create([
            'user_id' => $user->user_id,
            'name' => $validated['name'] ?? '',
            'email' => $user->email,
        ]);
    }

    // Issue token
    $token = $user->createToken('token_auth')->plainTextToken;

    return response()->json([
        'user' => $user,
        'token' => $token
    ], 201);
}








    // LOGIN
    public function login(Request $request)
    {
        $fields = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        // Find user
        $user = User::where('email', $fields['email'])->first();

        // Check credentials
        if (!$user || !Hash::check($fields['password'], $user->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        // Issue token
        $token = $user->createToken('token_auth')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    // LOGOUT
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    // LOGGED-IN USER
    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
