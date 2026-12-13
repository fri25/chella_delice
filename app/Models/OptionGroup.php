<?php

namespace App\Models;

use App\Enums\OptionSelection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Groupe d'options réutilisable : Parfum, Garniture, Décoration… */
class OptionGroup extends Model
{
    protected $fillable = ['name', 'selection', 'is_required', 'position'];

    protected function casts(): array
    {
        return ['selection' => OptionSelection::class, 'is_required' => 'boolean'];
    }

    public function options(): HasMany
    {
        return $this->hasMany(Option::class)->orderBy('position');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('position');
    }
}
