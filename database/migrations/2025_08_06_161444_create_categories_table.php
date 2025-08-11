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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
    $table->string('name')->unique();          // Nombre de la categoría
    $table->string('slug')->unique();          // URL amigable
    $table->text('description')->nullable();   // Descripción opcional
    $table->string('image_path')->nullable();  // Ruta de imagen
    $table->string('url_image')->nullable();  // Ruta de imagen en linea
    $table->boolean('is_active')->default(true); // Activa o no
    $table->timestamps();
});
      
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
