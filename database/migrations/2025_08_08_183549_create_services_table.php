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
        Schema::create('services', function (Blueprint $table) {
    $table->id();
    $table->foreignId('category_id')->constrained()->onDelete('cascade'); // Relación con categorías  
    $table->text('description')->nullable();   // Descripción opcional
    $table->string('image_path')->nullable();  // Ruta de imagen
    $table->string('icon')->nullable();  
    $table->string('url_image')->nullable();  // Ruta de imagen en linea
     $table->string('name_button')->nullable(); 
    $table->string('link')->nullable(); 
    $table->boolean('is_active')->default(true); 
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
