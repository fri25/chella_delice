<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

/** Bon de commande imprimable (atelier / livraison). Route protégée par l'authentification du back-office. */
class PrintOrderController extends Controller
{
    public function __invoke(Order $order): View
    {
        return view('admin.order-print', ['order' => $order->load(['items', 'deliveryZone'])]);
    }
}
