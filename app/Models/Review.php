<?php

namespace App\Models;

use App\Enums\ReviewStatus;
use App\Models\Concerns\OptimizesImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Avis client : déposé sur le site (en attente de validation) ou ajouté par la pâtissière
 * depuis le back-office (texte et/ou photo, ex. capture d'un message WhatsApp).
 */
class Review extends Model
{
    use OptimizesImages;

    /** Provenances proposées dans le back-office. */
    public const SOURCES = ['WhatsApp', 'Facebook', 'Instagram', 'TikTok', 'En boutique', 'Site web'];

    protected array $optimizedImages = ['photo'];

    protected $fillable = ['product_id', 'order_id', 'customer_name', 'rating', 'comment', 'photo', 'source', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['status' => ReviewStatus::class, 'rating' => 'integer', 'published_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        // Un avis publié porte toujours une date de publication, y compris s'il est créé directement « Publié ».
        static::saving(function (Review $review) {
            if ($review->status === ReviewStatus::Approved && ! $review->published_at) {
                $review->published_at = now();
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', ReviewStatus::Approved)->latest('published_at');
    }
}
