<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image_url',
        'nutritional_info',
        'is_published'
    ];

    protected $casts = [
        'is_published' => 'boolean'
    ];

    public function getImageUrlDisplayAttribute(): ?string
    {
        if (!$this->image_url) {
            return null;
        }
        if (str_starts_with($this->image_url, 'http') || str_starts_with($this->image_url, '/')) {
            return $this->image_url;
        }
        if (str_starts_with($this->image_url, 'recipes/')) {
            return asset('storage/' . $this->image_url);
        }
        return asset($this->image_url);
    }
}
