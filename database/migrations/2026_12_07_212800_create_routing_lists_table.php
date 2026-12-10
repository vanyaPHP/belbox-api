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
        Schema::create('routing_lists', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('status');
            $table->foreignUuid('assigned_driver')->nullable()->constrained('employees')->nullOnUpdate();
            $table->foreignUuid('assigned_vehicle')->nullable()->constrained('vehicles')->nullOnDelete();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->foreignUuid('created_by')->nullable()->constrained('employees')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routing_lists');
    }
};
