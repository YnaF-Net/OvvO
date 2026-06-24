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
        Schema::create('laundry_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laundry_request_id')->constrained('laundry_requests')->cascadeOnDelete();
            $table->foreignId('service_id')->constrained('laundry_services')->cascadeOnDelete();
            $table->integer('qty');
            $table->decimal('price', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laundry_request_items');
    }
};
