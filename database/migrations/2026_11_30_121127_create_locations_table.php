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
        Schema::create('locations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('status');
            $table->string('type');
            $table->unsignedSmallInteger('number')->unique();
            $table->string('city');
            $table->string('street');
            $table->unsignedSmallInteger('house_number');
            $table->unsignedTinyInteger('housing_number')->nullable();
            $table->jsonb('metadata');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
