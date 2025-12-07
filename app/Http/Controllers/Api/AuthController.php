<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;




class AuthController extends Controller
{
    // REGISTER

    public function register(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
    ]);

    $user = User::create([
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'role' => 'student', // or dynamic
    ]);

    // Create the student row
    $student = Student::create([
        'user_id' => $user->user_id,
        'name' => $request->name ?? '',
        'email' => $user->email,
    ]);

    return response()->json([
        'message' => 'User registered successfully',
        'user' => $user,
        'student' => $student
    ]);
}





  /*  public function register(Request $request)
    {
        $fields = $request->validate([
            'email' => 'required|string|max:50|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,student',
        ]);

        $user = User::create([
            'email' => $fields['email'],
            'password' => bcrypt($fields['password']),
            'role' => $fields['role'],
        ]);

        $token = $user->createToken('token_auth')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }*/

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
