<?php

namespace App\Services\Pricing;

use App\Models\Option;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\Cart\CartLine;
use Illuminate\Support\Collection;

final readonly class PricedLine
{
    /**
     * @param  Collection<int, Option>  $options
     */
    public function __construct(
        public CartLine $line,
        public Product $product,
        public ?ProductVariant $variant,
        public Collection $options,
        public int $unitPrice,
        public int $total,
    ) {}
}
