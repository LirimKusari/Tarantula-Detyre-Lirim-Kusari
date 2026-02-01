<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('notification_preferences', function(Blueprint $table){
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('type'); // 1=announcement, 2=assignment_reminder, 3=grade_feedback, 4=deadline
            $table->boolean('email')->default(true);
            $table->boolean('in_app')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'type']);
        });
    }

    public function down(): void{
        Schema::dropIfExists('notification_preferences');
    }
};
