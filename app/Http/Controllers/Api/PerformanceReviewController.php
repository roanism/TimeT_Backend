<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PerformanceReview;
use Illuminate\Http\Request;

class PerformanceReviewController extends Controller
{
    public function index()
    {
        return response()->json(PerformanceReview::with(['student', 'admin'])->get());
    }

    public function show($id)
    {
        $review = PerformanceReview::with(['student', 'admin'])->find($id);

        return $review
            ? response()->json($review)
            : response()->json(['error' => 'Performance review not found'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'admin_id' => 'required|exists:admins,admin_id',
            'feedback' => 'nullable|string',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $review = PerformanceReview::create($data);
        return response()->json($review, 201);
    }

    public function update(Request $request, $id)
    {
        $review = PerformanceReview::find($id);
        if (!$review) return response()->json(['error' => 'Performance review not found'], 404);

        $review->update($request->only(['feedback', 'rating']));
        return response()->json($review);
    }

    public function destroy($id)
    {
        $review = PerformanceReview::find($id);
        if (!$review) return response()->json(['error' => 'Performance review not found'], 404);

        $review->delete();
        return response()->json(['message' => 'Performance review deleted']);
    }
}
