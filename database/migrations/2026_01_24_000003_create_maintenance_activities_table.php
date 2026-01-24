<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('maintenance_activities', function(Blueprint $table){
            $table->id();
            $table->unsignedInteger('action');
            $table->jsonb('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreignId('maintenance_request_id')->constrained()->onDelete('cascade');
        });
    }

    public function down(): void{
        Schema::dropIfExists('maintenance_activities');
    }
};
