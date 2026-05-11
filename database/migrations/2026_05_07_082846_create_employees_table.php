<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id('employee_id');

            // Department name with enum values instead of foreign key
            $table->enum('department_name', ['IT', 'HR', 'ADMINISTRATION', 'PROCUREMENT','ENGINEERING', 'SECURITY' ])->default('HR');

            $table->string('fullname', 255);
            $table->string('email', 100)->unique();
            $table->string('phone', 20)->nullable();
            $table->enum('gender', ['Male', 'Female'])->nullable();
            $table->string('position', 100);
            $table->decimal('salary', 10, 2);
            $table->date('dob');
            $table->date('joined_date');

            $table->timestamps();

            // Indexes
            $table->index('department_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};