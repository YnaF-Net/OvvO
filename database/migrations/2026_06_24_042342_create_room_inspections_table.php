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
        Schema::create('room_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('inspector_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->dateTime('inspection_date')->nullable();
            $table->string('room_condition')->nullable();
            $table->text('missing_items')->nullable();
            $table->text('damages')->nullable();
            $table->decimal('extra_charge', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->string('status')->default('Pending'); // Pending, Approved, Rejected
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_inspections');
    }
};
