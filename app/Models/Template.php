<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'thumbnail',
        'design_data',
        'price',
        'compare_price',
        'width',
        'height',
        'orientation',
        'is_active',
        'is_featured',
        'is_premium',
        'downloads_count',
        'views_count',
        'sort_order',
        'tags',
    ];

    protected $casts = [
        'design_data' => 'array',
        'tags' => 'array',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_premium' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Template $template) {
            if (empty($template->slug)) {
                $template->slug = Str::slug($template->name) . '-' . Str::random(6);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail && \Storage::disk('public')->exists($this->thumbnail)) {
            return \Storage::disk('public')->url($this->thumbnail);
        }

        return 'https://placehold.co/600x400/6366f1/ffffff/png?text=' . urlencode($this->name);
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return (int) round((($this->compare_price - $this->price) / $this->compare_price) * 100);
        }

        return null;
    }
}
