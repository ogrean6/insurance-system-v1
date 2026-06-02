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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
            $table->string('offer_code', 36)->unique();
            $table->string('package_name', 50);
            $table->decimal('premium_amount', 10);
            $table->string('premium_currency', 3)->default('RON');
            $table->decimal('deductible_amount', 10);
            $table->string('deductible_currency', 3)->default('RON');
            $table->json('coverage');
            $table->tinyInteger('duration_months')->default(12);
            $table->enum('status', ['active', 'selected', 'expired'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
