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
      Schema::create('settings', function (Blueprint $table) {
    $table->id();
    $table->string('site_name')->nullable();
    $table->string('domain')->nullable();
    $table->string('email')->nullable();
    $table->string('phone')->nullable();
    $table->string('address')->nullable();
    $table->json('social_links')->nullable(); // Redes sociales en formato JSON { "facebook": "...", "instagram": "...", ... }
    $table->string('logo_path')->nullable();  // Ruta del logo
    $table->string('color_one')->default('#7c136b')->nullable();;
$table->string('color_two')->default('#3fced3')->nullable();;
$table->string('color_tree')->default('#7e0d8d')->nullable();;
$table->string('color_four')->default('#FFFFFF')->nullable();;
$table->string('color_five')->default('#F8F9FA')->nullable();;
$table->string('color_six')->default('#1866b4ff')->nullable();;
$table->string('color_seven')->default('#1866b4ff')->nullable();;
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
