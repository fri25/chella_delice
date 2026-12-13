<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMode;
use App\Http\Requests\CheckoutRequest;
use App\Models\DeliveryZone;
use App\Services\Cart\CartService;
use App\Services\Orders\OrderService;
use App\Services\Pricing\PriceCalculator;
use App\Services\Scheduling\AvailabilityService;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Livraison & date → coordonnées → récapitulatif → validation. */
class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private PriceCalculator $pricing,
        private AvailabilityService $availability,
        private OrderService $orders,
    ) {}

    public function create(): View|RedirectResponse
    {
        $quote = $this->pricing->quoteCart($this->cart);

        if ($quote->isEmpty()) {
            return redirect()->route('cart.show');
        }

        $today = CarbonImmutable::today();

        return view('pages.checkout', [
            'quote' => $quote,
            'zones' => DeliveryZone::active()->get(),
            'earliest' => $this->availability->earliest($quote->maxLeadHours),
            'unavailable' => $this->availability->unavailableDates($today, $today->addDays(120), $quote->maxLeadHours),
            'timeSlots' => $this->availability->timeSlots(),
            'allowsPayOnPickup' => $this->pricing->allowsPayOnPickup($quote),
        ]);
    }

    /** Récapitulatif avant validation : tout est revérifié et recalculé côté serveur. */
    public function review(CheckoutRequest $request): View|RedirectResponse
    {
        $data = $request->toData();

        try {
            $quote = $this->orders->prepare(array_values($this->cart->lines()), $data);
        } catch (DomainException $e) {
            return redirect()->route('checkout.create')->withInput()->withErrors(['checkout' => $e->getMessage()]);
        }

        // Permet au bouton « Modifier » de retrouver le formulaire pré-rempli.
        $request->flashExcept('website');

        return view('pages.checkout-review', [
            'data' => $data,
            'quote' => $quote,
            'zone' => $data->deliveryZoneId ? DeliveryZone::find($data->deliveryZoneId) : null,
            'input' => $request->safe()->except('website'),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->orders->place(array_values($this->cart->lines()), $request->toData());
        } catch (DomainException $e) {
            return redirect()->route('checkout.create')->withInput()->withErrors(['checkout' => $e->getMessage()]);
        }

        $this->cart->clear();
        session()->put("orders.{$order->number}", $order->tracking_token);

        return $order->payment_mode === PaymentMode::OnPickup
            ? redirect()->route('orders.confirmation', $order)
            : redirect()->route('payments.start', $order);
    }

    /** Jours indisponibles pour le sélecteur de date (90 jours glissants). */
    public function availability(): JsonResponse
    {
        $quote = $this->pricing->quoteCart($this->cart);
        $from = CarbonImmutable::today();

        return response()->json([
            'earliest' => $this->availability->earliest($quote->maxLeadHours)->toDateString(),
            'unavailable' => $this->availability->unavailableDates($from, $from->addDays(90), $quote->maxLeadHours),
        ]);
    }
}
