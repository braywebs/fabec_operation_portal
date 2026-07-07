<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, convert to varchar to allow modification
        DB::statement("ALTER TABLE requests MODIFY status VARCHAR(50) NOT NULL DEFAULT 'pending'");
        
        // Then set the new ENUM values
        DB::statement("ALTER TABLE requests MODIFY status ENUM('pending', 'approved', 'rejected', 'processed', 'ceo_approved') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE requests MODIFY status ENUM('pending', 'approved', 'rejected', 'processed') NOT NULL DEFAULT 'pending'");
    }
};