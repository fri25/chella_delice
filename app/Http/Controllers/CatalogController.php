<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /** Catalogue complet avec filtres : ?categorie=&occasion=&prix_min=&prix_max=&q= */
    public function index(Request $request): View
    {
        return $this->render($request->only(['categorie', 'occasion', 'prix_min', 'prix_max', 'q']));
    }

    public function category(Request $request, Category $category): View
    {
        abort_unless($category->is_visible, 404);

        return $this->render([...$request->only(['occasion', 'prix_min', 'prix_max', 'q']), 'categorie' => $category->slug], $category);
    }

    public function event(Request $request, Event $event): View
    {
        abort_unless($event->is_visible, 404);

        return $this->render([...$request->only(['categorie', 'prix_min', 'prix_max', 'q']), 'occasion' => $event->slug], event: $event);
    }

    private function render(array $filters, ?Category $category = null, ?Event $event = null): View
    {
        return view('pages.catalog', [
            'products' => Product::visible()
                ->filter($filters)
                ->with(['images', 'category'])
                ->orderByDesc('is_featured')->orderBy('position')
                ->paginate(24)
                ->withQueryString(),
            'filters' => $filters,
            'categories' => Category::visible()->get(),
            'events' => Event::visible()->get(),
            'currentCategory' => $category,
            'currentEvent' => $event,
        ]);
    }
}
