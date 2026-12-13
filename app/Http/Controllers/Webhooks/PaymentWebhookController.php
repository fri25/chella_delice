<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Notifications serveur-à-serveur de FedaPay / KkiaPay : source de vérité des paiements. */
class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, string $provider, PaymentManager $payments): Response
    {
        $result = $payments->gateway($provider)->parseWebhook($request);

        if ($result) {
            $payments->apply($result);
        }

        return response()->noContent();
    }
}
