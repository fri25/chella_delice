<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\WhatsApp\WhatsAppLink;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product, WhatsAppLink $whatsapp): View
    {
        abort_unless($product->is_visible, 404);

        $product->load([
            'category', 'events', 'images',
            'variants' => fn ($q) => $q->where('is_active', true),
            'optionGroups.options' => fn ($q) => $q->where('is_active', true),
        ]);

        return view('pages.product', [
            'product' => $product,
            'whatsappUrl' => $whatsapp->aboutProduct($product),
            // Données de prix pour l'estimation live côté Alpine.js (le serveur recalcule toujours).
            'pricing' => [
                'base' => $product->base_price,
                'variants' => $product->variants->pluck('price', 'id'),
                'options' => $product->optionGroups->flatMap->options->pluck('price_delta', 'id'),
            ],
            'related' => Product::visible()->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)->with('images')->inRandomOrder()->limit(4)->get(),
        ]);
    }
}
