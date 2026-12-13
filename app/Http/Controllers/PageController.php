<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    /**
     * Sections de la grille tarifaire, dans l'ordre d'affichage : une par catégorie.
     * Les produits visibles de ces catégories y apparaissent automatiquement.
     */
    private const PRICE_SECTIONS = [
        'gateaux-devenement' => ['title' => 'Gâteaux & Cakes', 'tagline' => 'Des douceurs pour toutes les occasions !', 'layout' => 'cards'],
        'mini-cakes' => ['title' => 'Mini cakes', 'tagline' => 'Par lot de 20 pièces', 'layout' => 'cards'],
        'petits-fours-et-mignardises' => ['title' => 'Mini fours & Mignardises', 'tagline' => 'Des petites bouchées, de grands plaisirs !', 'layout' => 'list'],
    ];

    public function prices(): View
    {
        $productsByCategory = Product::visible()
            ->whereHas('category', fn ($query) => $query->whereIn('slug', array_keys(self::PRICE_SECTIONS)))
            ->with(['category', 'images', 'variants' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('position')
            ->get()
            ->groupBy('category.slug');

        $sections = collect(self::PRICE_SECTIONS)
            ->map(fn (array $section, string $slug) => [...$section, 'slug' => $slug, 'products' => $productsByCategory->get($slug, collect())])
            ->filter(fn (array $section) => $section['products']->isNotEmpty())
            ->values();

        return view('pages.prices', ['sections' => $sections]);
    }

    public function legal(): View
    {
        return view('pages.legal');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }
}
