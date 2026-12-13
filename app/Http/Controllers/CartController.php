<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Services\Cart\CartLine;
use App\Services\Cart\CartService;
use App\Services\Media\ImageOptimizer;
use App\Services\Pricing\PriceCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class CartController extends Controller
{
    public function __construct(private CartService $cart, private PriceCalculator $pricing) {}

    public function show(): View
    {
        return view('pages.cart', [
            'quote' => $this->pricing->quoteCart($this->cart),
        ]);
    }

    public function store(AddToCartRequest $request): RedirectResponse
    {
        $productId = $request->integer('product_id');
        $variantId = $request->filled('variant_id') ? $request->integer('variant_id') : null;
        $optionIds = array_values(array_map('intval', $request->input('options', [])));

        // Vérifie la combinaison (taille active, options obligatoires…) avant d'ajouter.
        try {
            $this->pricing->priceLine(new CartLine('check', $productId, $variantId, 1, $optionIds));
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['options' => $e->getMessage()]);
        }

        $this->cart->add(
            productId: $productId,
            variantId: $variantId,
            quantity: $request->integer('quantity', 1),
            optionIds: $optionIds,
            message: $request->input('message'),
            theme: $request->input('theme'),
            inspirationPhoto: $this->storeInspirationPhoto($request),
        );

        return redirect()->route('cart.show')->with('status', 'Produit ajouté au panier.');
    }

    /** Photo d'un client : disque privé (non accessible publiquement), convertie en WebP. */
    private function storeInspirationPhoto(Request $request): ?string
    {
        $path = $request->file('inspiration_photo')?->store('inspirations', 'local');

        return $path ? (new ImageOptimizer('local'))->optimize($path) : null;
    }

    public function update(Request $request, string $line): RedirectResponse
    {
        $this->cart->updateQuantity($line, (int) $request->validate(['quantity' => 'required|integer|min:0|max:100'])['quantity']);

        return back();
    }

    public function destroy(string $line): RedirectResponse
    {
        $this->cart->remove($line);

        return back();
    }
}
