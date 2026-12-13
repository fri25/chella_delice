<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\WhatsApp\WhatsAppLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Confirmation et suivi de commande, sans compte client (jeton secret). */
class OrderController extends Controller
{
    public function confirmation(Order $order, WhatsAppLink $whatsapp): View
    {
        abort_unless(session("orders.{$order->number}") === $order->tracking_token, 404);

        return view('pages.order-confirmation', [
            'order' => $order->load(['items', 'deliveryZone']),
            'whatsappUrl' => $whatsapp->orderSummary($order),
            'trackingUrl' => route('orders.track', [$order, 't' => $order->tracking_token]),
        ]);
    }

    /** Formulaire « Suivre ma commande » : numéro + téléphone. */
    public function lookup(Request $request): View|RedirectResponse
    {
        if (! $request->filled(['numero', 'telephone'])) {
            return view('pages.order-lookup');
        }

        $order = Order::where('number', strtoupper(trim($request->query('numero'))))
            ->where('customer_phone', 'like', '%'.substr(preg_replace('/\D/', '', $request->query('telephone')), -8))
            ->first();

        return $order
            ? redirect()->route('orders.track', [$order, 't' => $order->tracking_token])
            // Redirection sans paramètres : pas de boucle, et le formulaire est pré-rempli via old().
            : redirect()->route('orders.lookup')->withInput()
                ->withErrors(['numero' => 'Aucune commande ne correspond à ce numéro et ce téléphone.']);
    }

    public function track(Request $request, Order $order): View
    {
        abort_unless(hash_equals($order->tracking_token, (string) $request->query('t')), 404);

        return view('pages.order-track', ['order' => $order->load(['items', 'deliveryZone', 'statusHistory'])]);
    }
}
