<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            // Primary Key
            $table->id('request_id');
            
            // Foreign Keys
            $table->foreignId('user_id')
                ->constrained('users', 'user_id')
                ->onDelete('restrict');
            $table->string('request_name', 200);
            $table->date('request_date');
            $table->enum('department_name', ['IT','HR','ADMINISTRATION','PROCUREMENT','ENGINEERING', 'SECURITY'])->default('HR');            
            $table->string('site', 100)->nullable();
            $table->string('service_category', 100);
            $table->string('mode_of_payment', 50);
            $table->string('bank_no', 50)->nullable();
            $table->string('phone_no', 20)->nullable();
            $table->text('description')->nullable();
            $table->decimal('total_amount', 15, 2);
            $table->string('words_amount', 255)->nullable();
            $table->string('uploadfile1')->nullable();
            $table->string('uploadfile2')->nullable();
            
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Completed', 'Cancelled'])
                ->default('Pending');
            
            $table->string('current_approver_role', 100)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->string('approved_by', 100)->nullable();
            $table->timestamp('approved_at')->nullable();
            
            // Tracking Fields
            $table->timestamps();     
            $table->softDeletes();    
            
            // Performance Indexes
            $table->index('request_name');
            $table->index('request_date');
            $table->index('department_name'); 
            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};