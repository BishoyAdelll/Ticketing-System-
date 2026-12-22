<?php

use App\Models\Lead;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('category')->default('residential'); 
            $table->string('property_type')->nullable(); 
            $table->string('district'); 
            $table->decimal('area', 8, 2); 
            $table->decimal('budget', 12, 2);
            $table->decimal('down_payment', 12, 2);
            $table->unsignedInteger('installment_years'); 
            $table->boolean('interested')->default(false); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
