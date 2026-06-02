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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('national_id_number', 20)->unique();
            $table->string('email', 255)->unique();
            $table->string('phone', 20);
            $table->string('street', 255);
            $table->string('street_number', 20);
            $table->string('city', 100);
            $table->string('county', 100);
            $table->string('postal_code', 10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
