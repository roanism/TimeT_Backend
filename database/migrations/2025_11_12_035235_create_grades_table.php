<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('grades', function (Blueprint $table) {
            $table->id('grade_id');
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('task_id');
            $table->decimal('score', 5, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('student_id')
                  ->references('student_id')
                  ->on('students')
                  ->onDelete('cascade');

            $table->foreign('task_id')
                  ->references('task_id')
                  ->on('tasks')
                  ->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('grades');
    }
};
