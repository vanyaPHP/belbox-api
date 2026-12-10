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
        Schema::create('parcels', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('original_id')->nullable()
                ->constrained('parcels')
                ->nullOnDelete();
            $table->string('status');
            $table->string('tracking_number')->unique();

            $table->foreignUuid('sender_id')->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('receiver_full_name');
            $table->string('receiver_phone_number');
            $table->string('receiver_email');


            $table->unsignedInteger('weight_grams');
            $table->unsignedInteger('length_sm');
            $table->unsignedInteger('width_sm');
            $table->unsignedInteger('height_sm');

            $table->string('delivery_type');
            $table->foreignUuid('start_location_id')->nullable()
                ->constrained('locations')
                ->nullOnDelete();
            $table->foreignUuid('current_location_id')->nullable()
                ->constrained('locations')
                ->nullOnDelete();
            $table->foreignUuid('finish_location_id')->nullable()
                ->constrained('locations')
                ->nullOnDelete();
            $table->uuid('current_cell_id')->nullable()->index();

            $table->string('city')->nullable();
            $table->string('street')->nullable();
            $table->unsignedSmallInteger('house_number')->nullable();
            $table->unsignedSmallInteger('housing_number')->nullable();
            $table->unsignedSmallInteger('apartment_number')->nullable();

            $table->string('shipment_payer');
            $table->string('cash_on_delivery_payer');

            $table->jsonb('services');
            $table->date('accepted_at')->nullable();
            $table->date('issued_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parcels');
    }
};
