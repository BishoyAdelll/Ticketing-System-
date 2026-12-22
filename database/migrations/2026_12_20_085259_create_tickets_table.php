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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique();
            $table->string('project_name');
            $table->string('communication_type');

            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('ticket_creator')->nullable()->constrained('users')->nullOnDelete();

            $table->string('client_name')->nullable();
            $table->string('client_code')->nullable();
            $table->json('item_ids')->nullable();
            $table->json('sub_category')->nullable();

            $table->foreignId('channel_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments'); 
            $table->foreignId('department_category_id')->nullable()->constrained('department_categories'); 
            $table->foreignId('priority_id')->nullable()->constrained('priorities'); 
            $table->foreignId('status_id')->nullable()->constrained('status'); 


            $table->json('attachments')->nullable();
            $table->text('summary')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->timestamp('sla_due_at')->nullable(); // تاريخ انتهاء SLA التيكت
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
