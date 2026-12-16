<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'category_id', 'brand', 'specification', 'description', 'price', 'stock', 'unit', 'image', 'is_active'];

    protected $casts = ['price' => 'decimal:2', 'stock' => 'integer', 'is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function categoryInfo(): ?Category
    {
        if ($this->relationLoaded('category')) {
            return $this->getRelation('category');
        }

        return $this->category()->first();
    }

    public function getCategoryNameAttribute(): ?string
    {
        return $this->categoryInfo()?->name;
    }

    public function getCategorySlugAttribute(): ?string
    {
        return $this->categoryInfo()?->slug;
    }
}
