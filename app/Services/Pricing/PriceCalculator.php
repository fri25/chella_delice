<?php

namespace App\Services\Pricing;

use App\Enums\OptionSelection;
use App\Models\DeliveryZone;
use App\Models\Product;
use App\Models\PromoCode;
use App\Services\Cart\CartLine;
use App\Services\Cart\CartService;
use App\Services\Settings\Settings;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

/**
 * Source de vérité des prix. Le front (Alpine.js) affiche une estimation ;
 * ce service recalcule tout depuis la base à chaque étape et à la validation.
 */
class PriceCalculator
{
    public function __construct(private Settings $settings) {}

    /**
     * @throws ModelNotFoundException produit masqué ou supprimé
     * @throws InvalidArgumentException combinaison taille / options invalide
     */
    public function priceLine(CartLine $line): PricedLine
    {
        $product = Product::visible()
            ->with(['images', 'variants', 'optionGroups.options.group'])
            ->findOrFail($line->productId);

        $variant = $line->variantId ? $product->variants->firstWhere('id', $line->variantId) : null;

        if ($line->variantId && ! $variant?->is_active) {
            throw new InvalidArgumentException('Cette taille n’est plus disponible.');
        }

        if (! $line->variantId && $product->variants->where('is_active', true)->isNotEmpty()) {
            throw new InvalidArgumentException('Merci de choisir une taille.');
        }

        // Seules les options rattachées au produit et actives sont prises en compte.
        $options = $product->optionGroups
            ->flatMap->options
            ->where('is_active', true)
            ->whereIn('id', $line->optionIds)
            ->values();

        foreach ($product->optionGroups as $group) {
            $chosen = $options->where('option_group_id', $group->id)->count();

            if ($group->is_required && $chosen === 0) {
                throw new InvalidArgumentException("Merci de choisir : {$group->name}.");
            }
            if ($group->selection === OptionSelection::Single && $chosen > 1) {
                throw new InvalidArgumentException("Un seul choix possible pour : {$group->name}.");
            }
        }

        $unit = ($variant?->price ?? $product->base_price) + (int) $options->sum('price_delta');

        return new PricedLine($line, $product, $variant, $options, $unit, $unit * $line->quantity);
    }

    /**
     * Chiffre des lignes supposées valides (lève une exception sinon).
     *
     * @param  iterable<CartLine>  $lines
     */
    public function quote(iterable $lines, ?DeliveryZone $zone = null, ?PromoCode $promo = null): Quote
    {
        $priced = [];
        foreach ($lines as $line) {
            $priced[] = $this->priceLine($line);
        }

        return $this->summarize($priced, $zone, $promo);
    }

    /**
     * Chiffre le panier de la session en retirant les articles devenus indisponibles
     * (produit masqué, taille supprimée…) plutôt que d'afficher une erreur au client.
     */
    public function quoteCart(CartService $cart, ?DeliveryZone $zone = null, ?PromoCode $promo = null): Quote
    {
        $priced = [];
        foreach ($cart->lines() as $id => $line) {
            try {
                $priced[] = $this->priceLine($line);
            } catch (ModelNotFoundException|InvalidArgumentException) {
                $cart->remove($id);
                session()->flash('status', 'Un article n’est plus disponible et a été retiré de votre panier.');
            }
        }

        return $this->summarize($priced, $zone, $promo);
    }

    /** « Payer au retrait » : uniquement sans sur-mesure et sous le seuil fixé par la pâtisserie. */
    public function allowsPayOnPickup(Quote $quote): bool
    {
        return ! $quote->hasCustomItems && $quote->total <= $this->settings->payOnPickupMax();
    }

    /**
     * @param  list<PricedLine>  $priced
     */
    private function summarize(array $priced, ?DeliveryZone $zone, ?PromoCode $promo): Quote
    {
        $subtotal = array_sum(array_map(fn (PricedLine $l) => $l->total, $priced));
        $promoApplies = (bool) $promo?->isUsableFor($subtotal);
        $discount = $promoApplies ? $promo->discountFor($subtotal) : 0;
        $deliveryFee = $zone?->fee ?? 0;
        $total = $subtotal - $discount + $deliveryFee;

        $rate = $this->settings->depositRate();
        $deposit = min($total, (int) (ceil($total * $rate / 100 / 100) * 100)); // arrondi à la centaine supérieure

        return new Quote(
            lines: $priced,
            subtotal: $subtotal,
            deliveryFee: $deliveryFee,
            discount: $discount,
            total: $total,
            depositRate: $rate,
            depositAmount: $deposit,
            hasCustomItems: (bool) array_filter($priced, fn (PricedLine $l) => $l->product->is_customizable),
            maxLeadHours: $priced ? max(array_map(fn (PricedLine $l) => $l->product->min_lead_hours, $priced)) : 0,
            promoCode: $promoApplies ? $promo->code : null,
        );
    }
}
