<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image_url',
        'attributes',
        'is_active'
    ];

    protected $casts = [
        'attributes' => 'array',
        'is_active' => 'boolean',
        'price' => 'decimal:2'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlDisplayAttribute(): ?string
    {
        if (!$this->image_url) {
            return null;
        }
        if (str_starts_with($this->image_url, 'http') || str_starts_with($this->image_url, '/')) {
            return $this->image_url;
        }
        if (str_starts_with($this->image_url, 'products/') || str_starts_with($this->image_url, 'recipes/')) {
            return asset('storage/' . $this->image_url);
        }
        return asset($this->image_url);
    }
}
