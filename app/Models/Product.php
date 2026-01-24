<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'short_description', 'main_image', 'images', 'sizes', 'mode', 'discount_percentage', 'is_active'];

    protected $casts = [
        'images' => 'array',
        'sizes' => 'array',
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function prices()
    {
        return $this->hasMany(Price::class);
    }
}
