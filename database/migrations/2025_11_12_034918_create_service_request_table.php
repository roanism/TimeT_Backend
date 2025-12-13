<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->id('service_request_id');

            // from frontend
            $table->unsignedBigInteger('student_id');
            $table->string('title');
            $table->string('type');
            $table->text('details');
            $table->timestamp('appointment_datetime');
            $table->string('status')->default('Pending');
            $table->timestamp('submitted_at')->nullable();

            // admin handles approval later
            $table->enum('request_status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->unsignedBigInteger('admin_id')->nullable();

            $table->timestamps();

            // foreign keys
            $table->foreign('student_id')
                  ->references('student_id')
                  ->on('students')
                  ->onDelete('cascade');

            $table->foreign('admin_id')
                  ->references('admin_id')
                  ->on('admins')
                  ->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('service_requests');
    }
};
