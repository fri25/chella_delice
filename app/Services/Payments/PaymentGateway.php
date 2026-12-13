<?php

namespace App\Services\Payments;

use App\Models\Payment;
use Illuminate\Http\Request;

/** Contrat commun FedaPay / KkiaPay. Aucune donnée de paiement n'est stockée côté site. */
interface PaymentGateway
{
    /** Crée la transaction chez l'agrégateur et renvoie l'URL de paiement Mobile Money. */
    public function initiate(Payment $payment, string $returnUrl): PaymentIntent;

    /** Vérifie la signature du webhook et renvoie le résultat ; null si l'événement ne nous concerne pas. */
    public function parseWebhook(Request $request): ?PaymentResult;

    /** Interroge l'API (retour du client, réconciliation). */
    public function fetch(string $reference): PaymentResult;
}
