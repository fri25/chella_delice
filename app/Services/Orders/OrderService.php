<?php

namespace App\Services\Orders;

use App\Enums\FulfillmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMode;
use App\Events\OrderPlaced;
use App\Events\OrderStatusChanged;
use App\Models\DeliveryZone;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\User;
use App\Services\Cart\CartLine;
use App\Services\Pricing\PriceCalculator;
use App\Services\Pricing\Quote;
use App\Services\Scheduling\AvailabilityService;
use DomainException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

/** Création des commandes et cycle de vie des statuts. Utilisé par le front ET le back-office. */
class OrderService
{
    public function __construct(
        private PriceCalculator $pricing,
        private AvailabilityService $availability,
        private OrderNumberGenerator $numbers,
    ) {}

    /**
     * Vérifie que la commande est acceptable et la chiffre, sans rien enregistrer.
     * Utilisé par le récapitulatif ET juste avant l'enregistrement.
     *
     * @param  list<CartLine>  $lines
     *
     * @throws DomainException message affichable au client
     */
    public function prepare(array $lines, CheckoutData $data): Quote
    {
        if ($lines === []) {
            throw new DomainException('Votre panier est vide.');
        }

        $zone = $this->zoneFor($data);
        $promo = $data->promoCode ? PromoCode::where('code', $data->promoCode)->first() : null;

        try {
            $quote = $this->pricing->quote($lines, $zone, $promo);
        } catch (ModelNotFoundException|InvalidArgumentException) {
            throw new DomainException('Un article de votre panier n’est plus disponible. Merci de vérifier votre panier.');
        }

        if (! in_array($data->scheduledAt->format('H:i'), $this->availability->timeSlots(), true)) {
            throw new DomainException('Merci de choisir une heure pendant nos horaires d’ouverture.');
        }

        if (! $this->availability->isAvailable($data->scheduledAt, $quote->maxLeadHours)) {
            throw new DomainException('Cette date n’est pas disponible (délai de préparation, jour complet ou fermeture). Merci d’en choisir une autre.');
        }

        if ($data->paymentMode === PaymentMode::OnPickup && ! $this->pricing->allowsPayOnPickup($quote)) {
            throw new DomainException('Un acompte Mobile Money est requis pour cette commande.');
        }

        return $quote;
    }

    /**
     * @param  list<CartLine>  $lines
     */
    public function place(array $lines, CheckoutData $data): Order
    {
        $quote = $this->prepare($lines, $data);
        $zone = $this->zoneFor($data);
        $promo = $quote->promoCode ? PromoCode::where('code', $quote->promoCode)->first() : null;

        $order = DB::transaction(function () use ($data, $quote, $zone, $promo) {
            $order = Order::create([
                'number' => $this->numbers->next(),
                'tracking_token' => Str::random(40),
                'customer_name' => $data->customerName,
                'customer_phone' => $data->customerPhone,
                'customer_email' => $data->customerEmail,
                'customer_area' => $data->customerArea,
                'notes' => $data->notes,
                'fulfillment' => $data->fulfillment,
                'delivery_zone_id' => $zone?->id,
                'delivery_address' => $data->deliveryAddress,
                'scheduled_at' => $data->scheduledAt,
                'subtotal' => $quote->subtotal,
                'delivery_fee' => $quote->deliveryFee,
                'discount' => $quote->discount,
                'total' => $quote->total,
                'deposit_rate' => $data->paymentMode === PaymentMode::DepositOnline ? $quote->depositRate : 0,
                'deposit_amount' => match ($data->paymentMode) {
                    PaymentMode::DepositOnline => $quote->depositAmount,
                    PaymentMode::FullOnline => $quote->total,
                    PaymentMode::OnPickup => 0,
                },
                'promo_code_id' => $quote->discount > 0 ? $promo?->id : null,
                'payment_mode' => $data->paymentMode,
                'status' => $data->paymentMode === PaymentMode::OnPickup ? OrderStatus::Received : OrderStatus::PendingPayment,
                'source' => $data->source,
            ]);

            foreach ($quote->lines as $priced) {
                $order->items()->create([
                    'product_id' => $priced->product->id,
                    'product_variant_id' => $priced->variant?->id,
                    'product_name' => $priced->product->name,
                    'variant_label' => $priced->variant?->label,
                    'unit_price' => $priced->unitPrice,
                    'quantity' => $priced->line->quantity,
                    'line_total' => $priced->total,
                    'customization' => [
                        'options' => $priced->options->map(fn ($o) => [
                            'group' => $o->group->name,
                            'label' => $o->label,
                            'price_delta' => $o->price_delta,
                        ])->all(),
                        'message' => $priced->line->message,
                        'theme' => $priced->line->theme,
                    ],
                    'inspiration_photo' => $priced->line->inspirationPhoto,
                ]);
            }

            $order->statusHistory()->create(['to' => $order->status]);

            if ($order->promo_code_id) {
                $promo->increment('used_count');
            }

            return $order;
        });

        // Commande payable au retrait : elle est reçue tout de suite. Sinon on attend le webhook de paiement.
        if ($order->status === OrderStatus::Received) {
            OrderPlaced::dispatch($order);
        }

        return $order;
    }

    private function zoneFor(CheckoutData $data): ?DeliveryZone
    {
        if ($data->fulfillment !== FulfillmentType::Delivery) {
            return null;
        }

        return DeliveryZone::active()->find($data->deliveryZoneId)
            ?? throw new DomainException('Cette zone de livraison n’est pas desservie.');
    }

    public function transition(Order $order, OrderStatus $to, ?User $by = null, ?string $note = null): Order
    {
        $from = $order->status;

        if (! $from->canTransitionTo($to)) {
            throw new DomainException("Changement impossible : {$from->label()} → {$to->label()}.");
        }

        DB::transaction(function () use ($order, $from, $to, $by, $note) {
            $order->update([
                'status' => $to,
                'confirmed_at' => $to === OrderStatus::Confirmed ? now() : $order->confirmed_at,
                'cancelled_at' => $to === OrderStatus::Cancelled ? now() : $order->cancelled_at,
            ]);
            $order->statusHistory()->create(['from' => $from, 'to' => $to, 'note' => $note, 'user_id' => $by?->id]);
        });

        OrderStatusChanged::dispatch($order, $from, $to);

        return $order;
    }
}
