<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id('review_id');
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('admin_id');
            $table->text('feedback')->nullable();
            $table->unsignedTinyInteger('rating')->nullable()->checkBetween(1, 5);
            $table->timestamp('reviewed_at')->useCurrent();
            $table->timestamps();

            $table->foreign('student_id')
                  ->references('student_id')
                  ->on('students')
                  ->onDelete('cascade');

            $table->foreign('admin_id')
                  ->references('admin_id')
                  ->on('admins')
                  ->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('performance_reviews');
    }
};
