<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('approval_logs', function (Blueprint $table) {
            // Change action column to accept longer values
            $table->string('action', 100)->change();
            // OR use text if you want unlimited length
            // $table->text('action')->change();
        });
    }

    public function down(): void
    {
        Schema::table('approval_logs', function (Blueprint $table) {
            $table->string('action', 50)->change(); // Revert back
        });
    }
};