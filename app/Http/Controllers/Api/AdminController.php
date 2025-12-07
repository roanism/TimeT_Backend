<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return response()->json(Admin::with('user')->get());
    }

    public function show($id)
    {
        $admin = Admin::with(['user', 'serviceRequests', 'performanceReviews'])->find($id);
        return $admin
            ? response()->json($admin)
            : response()->json(['error' => 'Admin not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,user_id',
            'name' => 'required',
            'email' => 'required|email|unique:admins',
            'contact_number' => 'nullable',
        ]);

        $admin = Admin::create($data);
        return response()->json($admin, 201);
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::find($id);
        if (!$admin) return response()->json(['error' => 'Admin not found'], 404);

        $admin->update($request->only(['name', 'email', 'contact_number']));
        return response()->json($admin);
    }

    public function destroy($id)
    {
        $admin = Admin::find($id);
        if (!$admin) return response()->json(['error' => 'Admin not found'], 404);

        $admin->delete();
        return response()->json(['message' => 'Admin deleted successfully']);
    }
}
