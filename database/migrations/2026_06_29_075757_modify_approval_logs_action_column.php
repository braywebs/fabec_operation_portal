<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('approval_logs', function (Blueprint $table) {
            // Modify the action column to accept longer values
            $table->string('action', 100)->change();
            
            // If you want to make it even longer
            // $table->string('action', 255)->change();
        });
    }

    public function down(): void
    {
        Schema::table('approval_logs', function (Blueprint $table) {
            $table->string('action', 50)->change();
        });
    }
};