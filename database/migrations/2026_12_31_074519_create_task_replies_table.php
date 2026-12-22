<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('task_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); 

            $table->string('replied_by_name')->nullable();
            $table->string('replied_by_email')->nullable();

            $table->foreignId('from_department_id')->nullable()->constrained('departments')->nullOnDelete(); 
            $table->foreignId('next_department_id')->nullable()->constrained('departments')->nullOnDelete(); 

            $table->string('status')->nullable(); 
            $table->text('reply_notes');
            $table->json('attachments')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_replies');
    }
};
