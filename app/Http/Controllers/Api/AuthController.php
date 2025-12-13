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
        'college_id' => 'nullable|string',
        'first_name' => 'nullable|string',
        'last_name' => 'nullable|string',
        'middle_initial' => 'nullable|string',
        'course' => 'nullable|string',
        'year_level' => 'nullable|string',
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
        'first_name' => $validated['first_name'] ?? '',
        'last_name' => $validated['last_name'] ?? '',
        'middle_initial' => $validated['middle_initial'] ?? null,
        'college_id' => $validated['college_id'] ?? null,
        'course' => $validated['course'] ?? null,
        'year_level' => $validated['year_level'] ?? null,
    ]);

    }

    // If ADMIN → Create admin profile
    if ($validated['role'] === 'admin') {
        Admin::create([
            'user_id' => $user->user_id,
            'name' => $validated['name'] ?? '',
            'email' => $user->email,
        ]);
       Student::create([
        'user_id' => $user->user_id,
        'first_name' => $validated['first_name'] ?? '',
        'last_name' => $validated['last_name'] ?? '',
        'middle_initial' => $validated['middle_initial'] ?? null,
        'college_id' => $validated['college_id'] ?? null,
        'course' => $validated['course'] ?? null,
        'year_level' => $validated['year_level'] ?? null,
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
