<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AboutUs extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_path',
        'is_active',
        'url_image',
    ];
  protected $casts = [
        'is_active' => 'boolean',
    ];
    
    public function getImageUrlAttribute()
{
    if ($this->image_path && Storage::disk('public')->exists($this->image_path)) {
        return Storage::url($this->image_path);
    }
    // Ruta a imagen por defecto pública (puedes cambiarla según tu estructura)
    return asset('images/default-aboutus.png');
}
}
