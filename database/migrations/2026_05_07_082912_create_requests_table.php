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
                ->nullable()
                ->constrained('users', 'user_id')
                ->onDelete('set null');
            $table->foreignId('submitted_by')
                ->nullable()
                ->constrained('users', 'user_id')
                ->onDelete('set null');
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users', 'user_id')
                ->onDelete('set null');
            
            // Requester Information
            $table->string('request_name', 200);
            $table->date('date');
            
            // Department & Location
            $table->enum('department_name', [
                'Administration', 
                'Informatics', 
                'Engineering', 
                'Human Resource (HR)', 
                'Finance', 
                'Procurement'
            ])->default('Administration');
            $table->string('site', 100)->nullable();
            
            // Service & Payment Details
            $table->string('service_category', 100);
            $table->enum('mode_of_payment', ['Cash', 'Phone', 'Bank'])->default('Cash');
            $table->string('bank_name', 100)->nullable();
            $table->string('phone_provider', 50)->nullable();
            $table->string('bank_no', 50)->nullable();
            $table->string('phone_no', 20)->nullable();
            
            // Request Details
            $table->text('description');
            $table->decimal('total_amount', 15, 2);
            $table->string('words_amount', 2000);
            
            // Attachments
            $table->string('uploadfile1')->nullable();
            $table->string('uploadfile2')->nullable();
            
            // Status & Approval Workflow
            $table->enum('status', [
                'pending', 
                'approved', 
                'rejected', 
                'processed', 
                'cancelled'
            ])->default('pending');
            
            $table->string('current_approver_role', 100)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            
            // Tracking Fields
            $table->timestamps();     
            $table->softDeletes();    
            
            // Performance Indexes
            $table->index('request_name');
            $table->index('date');
            $table->index('department_name'); 
            $table->index('user_id');
            $table->index('submitted_by');
            $table->index('status');
            $table->index('mode_of_payment');
            $table->index('created_at');
            $table->index('deleted_at');
            
            // Composite indexes for common queries
            $table->index(['status', 'created_at']);
            $table->index(['department_name', 'status']);
            $table->index(['date', 'status']);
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