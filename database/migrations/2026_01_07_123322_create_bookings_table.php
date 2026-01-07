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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        // Hubungkan ke user yang login
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        $table->foreignId('travel_route_id')->constrained()->onDelete('cascade');
        $table->string('nama_penumpang');
        $table->string('nomor_kursi');
        $table->enum('status', ['pending', 'lunas', 'batal'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
