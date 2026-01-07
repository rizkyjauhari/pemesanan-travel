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
Schema::create('travel_routes', function (Blueprint $table) {
    $table->id();
    $table->string('tujuan');
    $table->string('asal');
    $table->dateTime('waktu_keberangkatan');
    $table->integer('harga');
    $table->integer('kapasitas');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_routes');
    }
};
