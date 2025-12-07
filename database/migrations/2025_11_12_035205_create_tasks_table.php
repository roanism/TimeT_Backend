<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id('task_id');
            $table->unsignedBigInteger('service_request_id')->nullable();
            $table->unsignedBigInteger('event_id')->nullable();
            $table->string('task_name');
            $table->enum('status', ['Pending', 'Ongoing', 'Completed'])->default('Pending');
            $table->timestamps();

            $table->foreign('service_request_id')
                  ->references('service_request_id')
                  ->on('service_requests')
                  ->onDelete('set null');

            $table->foreign('event_id')
                  ->references('event_id')
                  ->on('events')
                  ->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::dropIfExists('tasks');
    }
};
