<?php

namespace App\Services\Cart;

use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Str;

/** Panier en session : aucun compte client requis. */
class CartService
{
    private const KEY = 'cart.lines';

    public function __construct(private Session $session) {}

    /** @return array<string, CartLine> */
    public function lines(): array
    {
        return array_map(CartLine::fromArray(...), $this->session->get(self::KEY, []));
    }

    /** Ajoute une ligne (un identifiant unique lui est attribué). */
    public function add(int $productId, ?int $variantId, int $quantity, array $optionIds = [],
        ?string $message = null, ?string $theme = null, ?string $inspirationPhoto = null): CartLine
    {
        $line = new CartLine((string) Str::uuid(), $productId, $variantId, max(1, $quantity),
            array_values(array_map('intval', $optionIds)), $message, $theme, $inspirationPhoto);

        $this->save([...$this->lines(), $line->id => $line]);

        return $line;
    }

    public function updateQuantity(string $lineId, int $quantity): void
    {
        $lines = $this->lines();

        if (! isset($lines[$lineId])) {
            return;
        }

        if ($quantity < 1) {
            $this->remove($lineId);

            return;
        }

        $lines[$lineId] = $lines[$lineId]->withQuantity($quantity);
        $this->save($lines);
    }

    public function remove(string $lineId): void
    {
        $lines = $this->lines();
        unset($lines[$lineId]);
        $this->save($lines);
    }

    public function count(): int
    {
        return array_sum(array_map(fn (CartLine $l) => $l->quantity, $this->lines()));
    }

    public function isEmpty(): bool
    {
        return $this->lines() === [];
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
    }

    /** @param  array<string, CartLine>  $lines */
    private function save(array $lines): void
    {
        $this->session->put(self::KEY, array_map(fn (CartLine $l) => $l->toArray(), $lines));
    }
}
