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
        Schema::create('routing_list_stops', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('routing_list_id')->constrained('routing_lists')->cascadeOnDelete();
            $table->unsignedSmallInteger('order');
            $table->boolean('is_completed');
            $table->foreignUuid('location_id')->nullable()->constrained('locations')->cascadeOnDelete();
            $table->string('delivery_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routing_list_stops');
    }
};
