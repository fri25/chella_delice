<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** « Nos réalisations » : gâteaux déjà livrés, filtrables par occasion. */
class GalleryController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('pages.gallery', [
            'items' => GalleryItem::where('is_visible', true)
                ->when($request->query('occasion'), fn ($q, $slug) => $q->whereRelation('event', 'slug', $slug))
                ->orderBy('position')->latest()
                ->paginate(30)->withQueryString(),
            'events' => Event::visible()->get(),
        ]);
    }
}
