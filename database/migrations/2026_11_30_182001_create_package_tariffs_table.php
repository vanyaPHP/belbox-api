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
        Schema::create('package_tariffs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->boolean('is_business');
            $table->string('name');
            $table->string('subtitle');
            $table->unsignedInteger('price_cops');
            $table->date('available_from');
            $table->date('available_to');
            $table->timestamps();

            $table->unique(['name', 'subtitle', 'is_business']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_tariffs');
    }
};
