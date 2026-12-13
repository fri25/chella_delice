<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            route('home'), route('catalog.index'), route('gallery'), route('quotes.create'),
            route('reviews.index'), route('pages.about'), route('pages.contact'), route('pages.prices'),
        ])
            ->merge(Category::visible()->get()->map(fn ($c) => route('catalog.category', $c)))
            ->merge(Event::visible()->get()->map(fn ($e) => route('catalog.event', $e)))
            ->merge(Product::visible()->get()->map(fn ($p) => route('products.show', $p)));

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
