<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Review;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'offers' => Offer::current()->get(),
            'featured' => Product::visible()->featured()->with('images')->orderBy('position')->limit(8)->get(),
            'categories' => Category::visible()->get(),
            'events' => Event::visible()->get(),
            'reviews' => Review::published()->limit(6)->get(),
        ]);
    }
}
