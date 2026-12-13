<?php

namespace App\Services\Payments\Gateways;

use App\Enums\TransactionStatus;
use App\Models\Payment;
use App\Services\Payments\PaymentGateway;
use App\Services\Payments\PaymentIntent;
use App\Services\Payments\PaymentResult;
use Illuminate\Http\Request;

/** Passerelle simulée (développement et tests) : tout paiement réussit au retour. */
class FakeGateway implements PaymentGateway
{
    public function initiate(Payment $payment, string $returnUrl): PaymentIntent
    {
        $reference = 'FAKE-'.$payment->id;

        return new PaymentIntent($reference, $returnUrl.'?reference='.$reference);
    }

    public function parseWebhook(Request $request): ?PaymentResult
    {
        return null;
    }

    public function fetch(string $reference): PaymentResult
    {
        $payment = Payment::where('provider_reference', $reference)->firstOrFail();

        return new PaymentResult($reference, TransactionStatus::Approved, $payment->amount, 'fake');
    }
}
