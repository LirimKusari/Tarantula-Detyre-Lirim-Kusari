<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    public function up(): void{
        Schema::dropIfExists('maintenance_activities');
        Schema::dropIfExists('maintenance_requests');
    }

    public function down(): void{
        // Recreate maintenance tables if rollback needed - kept minimal for uni management migration
    }
};
