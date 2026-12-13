<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Taille ou nombre de parts, avec son prix. */
class ProductVariant extends Model
{
    protected $fillable = ['product_id', 'label', 'servings', 'price', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['price' => 'integer', 'servings' => 'integer', 'is_active' => 'boolean'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
