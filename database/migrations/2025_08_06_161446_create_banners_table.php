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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
    $table->string('title')->nullable();
    $table->string('subtitle')->nullable();
    $table->string('image_path')->nullable(); // Ruta de la imagen
    $table->string('name_button')->nullable();  // Ruta de imagen en linea
    $table->string('link')->nullable();       // URL a la que redirige el banner
    $table->string('url_image')->nullable();  // Ruta de imagen en linea
    $table->boolean('is_active')->default(true);
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
