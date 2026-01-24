<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::create('maintenance_requests', function(Blueprint $table){
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->unsignedInteger('priority');
            $table->unsignedInteger('status');
            $table->string('image_path')->nullable();
            $table->timestamps();

            $table->foreignId('user_id')
                  ->references('id')->on('users');;
            $table->foreignId('technician_id')
                  ->nullable()
                  ->references("id")->on("users");
        });
    }

    public function down(): void{
        Schema::dropIfExists('maintenance_requests');
    }
};
