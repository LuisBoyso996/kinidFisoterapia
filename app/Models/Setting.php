<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
 use HasFactory;

    protected $fillable = [
        'site_name',
        'domain',
        'email',
        'phone',
        'address',
        'social_links',
        'logo_path',
        'color_one',
        'color_two',
        'color_tree',
        'color_four',
        'color_five',
        'color_six',
        'color_seven',
    ];

    protected $casts = [
        'social_links' => 'array',
    ];
    public function getLogoUrlAttribute()
    {
        return $this->logo_path
            ? Storage::url($this->logo_path)
            : asset('images/default-logo.png'); // <- Imagen por defecto si no hay logo
    }
}
