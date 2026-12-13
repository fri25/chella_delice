<?php

namespace App\Models;

use App\Enums\ProductAvailability;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description', 'description', 'availability',
        'base_price', 'min_lead_hours', 'is_customizable', 'allows_inspiration_photo',
        'is_featured', 'is_visible', 'position', 'seo_title', 'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'availability' => ProductAvailability::class,
            'base_price' => 'integer',
            'min_lead_hours' => 'integer',
            'is_customizable' => 'boolean',
            'allows_inspiration_photo' => 'boolean',
            'is_featured' => 'boolean',
            'is_visible' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('position');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('position');
    }

    public function optionGroups(): BelongsToMany
    {
        return $this->belongsToMany(OptionGroup::class)->withPivot('position')->orderByPivot('position');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /** Filtres du catalogue : catégorie, occasion, fourchette de prix, mot-clé. */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['categorie'] ?? null, fn ($q, $slug) => $q->whereRelation('category', 'slug', $slug))
            ->when($filters['occasion'] ?? null, fn ($q, $slug) => $q->whereRelation('events', 'slug', $slug))
            ->when($filters['prix_min'] ?? null, fn ($q, $min) => $q->where('base_price', '>=', (int) $min))
            ->when($filters['prix_max'] ?? null, fn ($q, $max) => $q->where('base_price', '<=', (int) $max))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$term}%")
                ->orWhere('short_description', 'like', "%{$term}%")));
    }
}
