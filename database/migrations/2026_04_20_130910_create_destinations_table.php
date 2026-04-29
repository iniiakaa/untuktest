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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');             // Nama destinasi, mis: "Situ Cileunca"
            $table->string('wilayah');          // "Priangan Barat / Tengah / Timur"
            $table->string('image');            // Path file: "destinations/img-hash.png"
            $table->string('link')->nullable(); // External URI (Google Maps, dll)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
