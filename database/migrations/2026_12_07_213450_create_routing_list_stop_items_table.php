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
        Schema::create('routing_list_stop_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('routing_list_stop_id')->constrained('routing_list_stops')->cascadeOnDelete();
            $table->foreignUuid('parcel_id')->constrained('parcels')->cascadeOnDelete();
            $table->string('action');
            $table->boolean('is_shipped');
            $table->boolean('is_accepted');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routing_list_stop_items');
    }
};
