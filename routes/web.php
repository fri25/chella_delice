<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Webhooks\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

/*
| Site public — URL en français pour le référencement local.
| Le back-office Filament est servi sous /{ADMIN_PATH} (voir AdminPanelProvider).
*/

Route::get('/', HomeController::class)->name('home');

// Catalogue
Route::get('/catalogue', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalogue/{category}', [CatalogController::class, 'category'])->name('catalog.category');
Route::get('/occasions/{event}', [CatalogController::class, 'event'])->name('catalog.event');
Route::get('/produit/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/realisations', GalleryController::class)->name('gallery');

// Panier (session)
Route::controller(CartController::class)->prefix('panier')->name('cart.')->group(function () {
    Route::get('/', 'show')->name('show');
    Route::post('/', 'store')->middleware('throttle:forms')->name('store');
    Route::patch('/{line}', 'update')->name('update');
    Route::delete('/{line}', 'destroy')->name('destroy');
});

// Commande
Route::controller(CheckoutController::class)->prefix('commande')->name('checkout.')->group(function () {
    Route::get('/', 'create')->name('create');
    Route::post('/recapitulatif', 'review')->name('review');
    Route::post('/', 'store')->middleware('throttle:forms')->name('store');
    Route::get('/disponibilites', 'availability')->name('availability'); // JSON pour le sélecteur de date
});

Route::get('/commande/{order}/confirmation', [OrderController::class, 'confirmation'])->name('orders.confirmation');
Route::get('/suivi', [OrderController::class, 'lookup'])->middleware('throttle:lookup')->name('orders.lookup');
Route::get('/suivi/{order}', [OrderController::class, 'track'])->name('orders.track');

// Paiement Mobile Money
Route::get('/paiement/{order}', [PaymentController::class, 'start'])->name('payments.start');
Route::get('/paiement/{order}/retour', [PaymentController::class, 'return'])->name('payments.return');
Route::post('/webhooks/paiement/{provider}', PaymentWebhookController::class)
    ->whereIn('provider', ['fedapay', 'kkiapay'])
    ->name('webhooks.payment');

// Devis et avis
Route::get('/devis', [QuoteController::class, 'create'])->name('quotes.create');
Route::post('/devis', [QuoteController::class, 'store'])->middleware('throttle:forms')->name('quotes.store');
Route::get('/avis', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/avis', [ReviewController::class, 'store'])->middleware('throttle:forms')->name('reviews.store');

// Pages
Route::controller(PageController::class)->group(function () {
    Route::get('/a-propos', 'about')->name('pages.about');
    Route::get('/contact', 'contact')->name('pages.contact');
    Route::get('/grille-tarifaire', 'prices')->name('pages.prices');
    Route::get('/mentions-legales', 'legal')->name('pages.legal');
    Route::get('/confidentialite', 'privacy')->name('pages.privacy');
});

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
