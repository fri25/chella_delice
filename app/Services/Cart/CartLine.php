<?php

namespace App\Services\Cart;

/** Ligne de panier sérialisable en session. Les prix ne sont PAS stockés : ils sont recalculés. */
final readonly class CartLine
{
    /**
     * @param  list<int>  $optionIds
     */
    public function __construct(
        public string $id,
        public int $productId,
        public ?int $variantId,
        public int $quantity,
        public array $optionIds = [],
        public ?string $message = null,          // texte à écrire sur le gâteau
        public ?string $theme = null,            // thème / couleurs souhaités
        public ?string $inspirationPhoto = null, // chemin du fichier déposé
    ) {}

    /** La session est sérialisée en JSON : on y stocke des tableaux, pas des objets. */
    public function toArray(): array
    {
        return get_object_vars($this);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) $data['id'],
            productId: (int) $data['productId'],
            variantId: isset($data['variantId']) ? (int) $data['variantId'] : null,
            quantity: (int) $data['quantity'],
            optionIds: array_map('intval', $data['optionIds'] ?? []),
            message: $data['message'] ?? null,
            theme: $data['theme'] ?? null,
            inspirationPhoto: $data['inspirationPhoto'] ?? null,
        );
    }

    public function withQuantity(int $quantity): self
    {
        return new self($this->id, $this->productId, $this->variantId, $quantity, $this->optionIds,
            $this->message, $this->theme, $this->inspirationPhoto);
    }
}
