<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::table('personal_access_tokens', function(Blueprint $table){
            $table->json("claims");
        });
    }

    public function down(): void{
        Schema::table('personal_access_tokens', function(Blueprint $table){
            $table->dropColumn("claims")->default(json_encode([]));
        });
    }
};
