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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->string('make', 100);
            $table->string('model', 100);
            $table->smallInteger('year');
            $table->string('chassis_number', 17)->unique();
            $table->smallInteger('engine_displacement_cc')->nullable();
            $table->enum('fuel_type', ['petrol', 'diesel', 'hybrid', 'electric']);
            $table->decimal('estimated_value', 10);
            $table->date('purchase_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
