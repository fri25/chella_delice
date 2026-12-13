<?php

namespace App\Services\WhatsApp;

use App\Models\Order;
use App\Models\Product;

/** Liens wa.me pré-remplis (aucune API requise). */
class WhatsAppLink
{
    public function to(string $message, ?string $number = null): string
    {
        $number = preg_replace('/\D/', '', $number ?? config('shop.contact.whatsapp'));

        return "https://wa.me/{$number}?text=".rawurlencode($message);
    }

    /** Bouton flottant présent sur toutes les pages. */
    public function general(): string
    {
        return $this->to('Bonjour Les Délices De Chella, je souhaite des informations.');
    }

    public function aboutProduct(Product $product): string
    {
        return $this->to("Bonjour, je suis intéressé(e) par : {$product->name}\n".route('products.show', $product));
    }

    /** Récapitulatif que le client envoie à la pâtisserie après sa commande. */
    public function orderSummary(Order $order): string
    {
        $lines = $order->items
            ->map(fn ($i) => "• {$i->quantity} × {$i->product_name}".($i->variant_label ? " ({$i->variant_label})" : ''))
            ->implode("\n");

        return $this->to(
            "Bonjour, voici ma commande {$order->number} :\n{$lines}\n"
            .'Pour le '.$order->scheduled_at->translatedFormat('l j F à H\hi')." — {$order->fulfillment->label()}\n"
            .'Total : '.number_format($order->total, 0, ',', ' ').' FCFA'
        );
    }
}
