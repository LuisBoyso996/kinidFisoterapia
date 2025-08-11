<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'is_active',
    ];

     protected $casts = [
        'is_active' => 'boolean',
    ];
 public function getLogoUrlAttribute()
    {
        return $this->logo_path
            ? Storage::url($this->logo_path)
            : asset('images/default-logo.png'); // <- Imagen por defecto si no hay logo
    }
    // Relación: una categoría tiene muchos posts
   
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
public function services()
    {
        return $this->hasMany(Service::class);
    }

}
