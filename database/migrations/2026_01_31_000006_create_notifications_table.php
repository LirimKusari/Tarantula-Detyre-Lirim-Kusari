<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('notifications', function(Blueprint $table){
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->nullable()->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('type'); // 1=announcement, 2=assignment_reminder, 3=grade_feedback, 4=deadline
            $table->string('title');
            $table->text('body')->nullable();
            $table->json('data')->nullable(); // Extra payload (assignment_id, etc.)
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void{
        Schema::dropIfExists('notifications');
    }
};
