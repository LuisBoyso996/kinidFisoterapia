<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'image_path',
          'url_image',
        'is_active',
    ];

     protected $casts = [
        'is_active' => 'boolean',
    ];
    public function getRouteKeyName()
{
    return 'slug';
}

     public function getImageUrlAttribute()
{
    if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
        return Storage::url($this->image_path);
    }
}
    // Ruta a imagen por defecto pública (puedes cambiarla según tu estructura)
  
    // Relación: un post pertenece a una categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
