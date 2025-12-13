<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    UserController, AdminController, StudentController, EventController,
    AttendanceController, ServiceRequestController, TaskController,
    GradeController, PerformanceReviewController, NotificationController, AuthController
};


// ==========================
// PUBLIC ROUTES
// ==========================
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);


// ==========================
// AUTHENTICATED ROUTES
// ==========================
Route::middleware('auth:sanctum')->group(function () {

    // Auth Self
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);


    // ======================
    // ADMIN-ONLY ROUTES
    // ======================
    Route::middleware('role:admin')->group(function () {

        Route::apiResource('users', UserController::class);
        Route::apiResource('admins', AdminController::class);
        Route::apiResource('students', StudentController::class);
        Route::apiResource('events', EventController::class);
        Route::apiResource('tasks', TaskController::class);
        Route::apiResource('grades', GradeController::class);
        Route::apiResource('performance-reviews', PerformanceReviewController::class);

        // Admin can view ALL attendance
        Route::apiResource('attendances', AttendanceController::class);

        // Admin can view + update ALL service requests
        // (Students cannot access these)
        Route::get('service-requests', [ServiceRequestController::class, 'index']);
        Route::get('service-requests/{id}', [ServiceRequestController::class, 'show']);
        Route::put('service-requests/{id}', [ServiceRequestController::class, 'update']);
        Route::delete('service-requests/{id}', [ServiceRequestController::class, 'destroy']);
        Route::put('/admin/request/{id}/status', [ServiceRequestController::class, 'updateStatus']);
    });


    // ======================
    // STUDENT-ONLY ROUTES
    // ======================
    Route::middleware('role:student')->group(function () {

        // Student attendance
        Route::get('my/attendance', [AttendanceController::class, 'index']);

        // Student grades
        Route::get('my/grades', function (Request $request) {
            return \App\Models\Grade::where('student_id', $request->user()->student->student_id)->get();
        });

        // Student can ONLY CREATE service requests
        Route::post('service-requests', [ServiceRequestController::class, 'store']);
        Route::get('my/service-requests', [ServiceRequestController::class, 'myRequests']);
        // Student notifications
        Route::get('notifications', [NotificationController::class, 'index']);
    });
});


// Default Laravel user route
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
