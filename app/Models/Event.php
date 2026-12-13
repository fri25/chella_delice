<?php

namespace App\Models;

use App\Models\Concerns\OptimizesImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Occasion : anniversaire, mariage, baptême, communion, baby shower… */
class Event extends Model
{
    use OptimizesImages;

    protected array $optimizedImages = ['image'];

    protected $fillable = ['name', 'slug', 'description', 'image', 'position', 'is_visible'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class);
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('is_visible', true)->orderBy('position');
    }
}
