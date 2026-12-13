<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(private PaymentManager $payments) {}

    /** Redirige vers la page de paiement Mobile Money de l'agrégateur. */
    public function start(Order $order): RedirectResponse
    {
        $this->authorizeSession($order);

        if ($order->status !== OrderStatus::PendingPayment) {
            return redirect()->route('orders.confirmation', $order);
        }

        try {
            $intent = $this->payments->start($order, route('payments.return', $order));
        } catch (Throwable $e) {
            Log::error("Paiement impossible à initier pour {$order->number} : {$e->getMessage()}");

            return redirect()->route('orders.confirmation', $order)
                ->with('status', 'Le service de paiement ne répond pas pour le moment. Réessayez dans quelques minutes ou écrivez-nous sur WhatsApp.');
        }

        return redirect()->away($intent->checkoutUrl);
    }

    /**
     * Retour du client après paiement. Le webhook reste la source de vérité ;
     * on interroge quand même l'API pour afficher un statut à jour sans attendre.
     */
    public function return(Order $order): RedirectResponse
    {
        $this->authorizeSession($order);

        $payment = $order->payments()->latest('id')->first();

        if ($payment?->provider_reference) {
            try {
                $this->payments->apply($this->payments->gateway($payment->provider->value === 'kkiapay' ? 'kkiapay' : null)->fetch($payment->provider_reference));
            } catch (Throwable $e) {
                // Pas bloquant : le webhook mettra la commande à jour.
                Log::warning("Vérification du paiement {$payment->provider_reference} impossible : {$e->getMessage()}");
            }
        }

        return redirect()->route('orders.confirmation', $order);
    }

    private function authorizeSession(Order $order): void
    {
        abort_unless(session("orders.{$order->number}") === $order->tracking_token, 404);
    }
}
