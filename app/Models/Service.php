<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
    'category_id',
    'description',
    'image_path',
    'icon',
    'url_image',
    'name_button',
    'link',
    'is_active',
];

  protected $casts = [
        'is_active' => 'boolean',
    ];
public function category()
{
    return $this->belongsTo(Category::class);
}
}
