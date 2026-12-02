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
        Schema::create('additional_charges', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->boolean('is_business');
            $table->string('service_type');
            $table->string('name');
            $table->string('calculation_type');
            $table->string('delivery_type')->nullable();
            $table->unsignedInteger('percentage_value')->nullable();
            $table->unsignedInteger('price_cops')->nullable();
            $table->date('available_from');
            $table->date('available_to');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('additional_charges');
    }
};
