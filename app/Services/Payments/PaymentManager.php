<?php

namespace App\Services\Payments;

use App\Enums\OrderStatus;
use App\Enums\PaymentKind;
use App\Enums\PaymentMode;
use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Enums\TransactionStatus;
use App\Events\OrderPlaced;
use App\Events\PaymentSucceeded;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Orders\OrderService;
use App\Services\Payments\Gateways\FakeGateway;
use App\Services\Payments\Gateways\FedaPayGateway;
use App\Services\Payments\Gateways\KkiaPayGateway;
use Illuminate\Support\Facades\DB;

class PaymentManager
{
    public function __construct(private OrderService $orders) {}

    public function gateway(?string $provider = null): PaymentGateway
    {
        return match ($provider ?? config('shop.payments.provider')) {
            'fedapay' => new FedaPayGateway(config('shop.payments.fedapay')),
            'kkiapay' => new KkiaPayGateway(config('shop.payments.kkiapay')),
            'fake' => new FakeGateway,
        };
    }

    /** Lance le paiement de l'acompte (ou du total) ; renvoie l'URL vers laquelle rediriger le client. */
    public function start(Order $order, string $returnUrl): PaymentIntent
    {
        $provider = config('shop.payments.provider');

        $payment = $order->payments()->create([
            'provider' => PaymentProvider::tryFrom($provider) ?? PaymentProvider::FedaPay,
            'kind' => $order->payment_mode === PaymentMode::FullOnline ? PaymentKind::Full : PaymentKind::Deposit,
            'amount' => $order->deposit_amount,
            'status' => TransactionStatus::Pending,
        ]);

        $intent = $this->gateway($provider)->initiate($payment, $returnUrl);
        $payment->update(['provider_reference' => $intent->reference, 'payload' => $intent->raw]);

        return $intent;
    }

    /** Applique un résultat vérifié. Idempotent : un webhook rejoué n'a aucun effet. */
    public function apply(PaymentResult $result): ?Payment
    {
        $payment = Payment::where('provider_reference', $result->reference)->first();

        if (! $payment || $payment->status === TransactionStatus::Approved) {
            return $payment;
        }

        $approved = $result->status === TransactionStatus::Approved;

        DB::transaction(function () use ($payment, $result, $approved) {
            $payment->update([
                'status' => $result->status,
                'payment_method' => $result->method,
                'payload' => $result->raw,
                'paid_at' => $approved ? now() : null,
            ]);

            if (! $approved) {
                return;
            }

            $order = Order::whereKey($payment->order_id)->lockForUpdate()->first();
            $paid = $order->amount_paid + $result->amount;
            $order->update([
                'amount_paid' => $paid,
                'payment_status' => $paid >= $order->total ? PaymentStatus::Paid : PaymentStatus::DepositPaid,
            ]);

            if ($order->status === OrderStatus::PendingPayment) {
                $this->orders->transition($order, OrderStatus::Received, note: 'Paiement Mobile Money reçu');
            }
        });

        if ($approved) {
            PaymentSucceeded::dispatch($payment);

            if ($payment->kind !== PaymentKind::Balance) {
                OrderPlaced::dispatch($payment->order->refresh());
            }
        }

        return $payment;
    }
}
