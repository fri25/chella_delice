<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;

/**
 * Importe les vraies photos de la boutique (database/seeders/photos, hors du dossier public) :
 * fiches produits, catégories et « Nos réalisations ».
 * Chaque photo est copiée sur le disque public puis convertie en WebP + miniature par le modèle (OptimizesImages).
 * Idempotent : une photo déjà importée est ignorée ; une image de catégorie déjà choisie n'est pas remplacée.
 *
 * Seules les photos retenues sont conservées : doublons, montages, images de stock ou d'autres sites,
 * captures de conversation et photos floues ont été écartés.
 */
class PhotoSeeder extends Seeder
{
    private const SOURCE = __DIR__.'/photos';

    /** Recadrages [largeur, hauteur, x, y] des captures d'écran (barres d'interface à retirer). */
    private const CROPS = [
        'chella_recent_petit-four_03' => [720, 1240, 0, 130],
    ];

    /** Par nom de produit (voir PriceListSeeder) : photos dans l'ordre d'affichage. */
    private const PRODUCTS = [
        'Gâteau d’anniversaire' => ['chella_recent_gateau_39', 'chella_recent_gateau_14', 'chella_recent_gateau_26', 'chella_recent_gateau_21'],
        'Gâteau d’anniversaire au chocolat' => ['chella_recent_gateau_07', 'chella_recent_gateau_15', 'chella_recent_gateau_35', 'chella_recent_gateau_11'],
        'Gâteau d’anniversaire personnalisé avec photo mangeable' => ['chella_recent_gateau_29', 'chella_recent_gateau_19'],
        'Pièce montée / Gâteau de mariage' => ['chella_recent_gateau_32'],
        'Mini gâteau (Bento cake)' => ['chella_gateau_10', 'chella_gateau_11', 'chella_gateau_04', 'chella_recent_gateau_25'],
        'Brownies au chocolat' => ['chella_recent_gateau_30'],
        'Croissant nature' => ['chella_recent_petit-four_02'],
        'Friand au poisson' => ['chella_recent_petit-four_02'],
        'Friand à la viande hachée' => ['chella_recent_petit-four_05'],
        'Roulé aux saucisses' => ['chella_recent_petit-four_06'],
        'Mini pizza au supplément fromage' => ['chella_recent_petit-four_04'],
        'Mini pizza à la viande hachée fromage' => ['chella_recent_petit-four_08'],
        'Pastels feuilletés à la viande hachée' => ['chella_recent_petit-four_03'],
    ];

    /** Produits mis en avant sur l'accueil (« Nos coups de cœur ») une fois illustrés. */
    private const FEATURED = [
        'Gâteau d’anniversaire', 'Gâteau d’anniversaire au chocolat', 'Gâteau d’anniversaire personnalisé avec photo mangeable',
        'Pièce montée / Gâteau de mariage', 'Mini gâteau (Bento cake)', 'Brownies au chocolat',
    ];

    private const CATEGORIES = [
        'gateaux-devenement' => 'chella_recent_gateau_07',
        'viennoiseries' => 'chella_recent_petit-four_10',
        'snacks' => 'chella_recent_petit-four_04',
        'petits-fours-et-mignardises' => 'chella_recent_petit-four_09',
        'traiteur' => 'chella_recent_petit-four_07',
    ];

    /** « Nos réalisations » : [photo, titre, occasion ou null], des plus récentes aux plus anciennes. */
    private const GALLERY = [
        ['chella_recent_gateau_07', 'Gâteau chocolat, drip et Oreo', 'anniversaire'],
        ['chella_recent_gateau_39', 'Gâteau d’anniversaire bleu', 'anniversaire'],
        ['chella_recent_gateau_29', 'Gâteau avec photo mangeable', 'anniversaire'],
        ['chella_recent_gateau_32', 'Gâteau à deux étages', 'anniversaire'],
        ['chella_recent_gateau_01', 'Gâteau d’anniversaire drip orange', 'anniversaire'],
        ['chella_recent_gateau_35', 'Gâteau noir et blanc « My Only »', 'anniversaire'],
        ['chella_recent_gateau_17', 'Gâteau papillons', 'anniversaire'],
        ['chella_recent_gateau_30', 'Brownies aux fraises', null],
        ['chella_recent_gateau_09', 'Gâteau chocolat personnalisé', 'anniversaire'],
        ['chella_recent_gateau_14', 'Gâteau d’anniversaire roses bleues', 'anniversaire'],
        ['chella_recent_gateau_19', 'Gâteau avec photo mangeable', 'anniversaire'],
        ['chella_recent_gateau_18', 'Gâteau drip jaune', 'anniversaire'],
        ['chella_recent_gateau_16', 'Gâteau fleurs rouges', 'anniversaire'],
        ['chella_recent_gateau_34', 'Gâteau violet', 'anniversaire'],
        ['chella_recent_gateau_31', 'Gâteau « Papa nous t’aimons »', 'anniversaire'],
        ['chella_recent_gateau_38', 'Gâteau cœur', null],
        ['chella_recent_gateau_33', 'Gâteau aux rubans', null],
        ['chella_recent_gateau_28', 'Gâteau mauve « 6 ans »', 'anniversaire'],
        ['chella_recent_gateau_27', 'Gâteau fleurs jaunes', 'anniversaire'],
        ['chella_recent_gateau_26', 'Gâteau rose', 'anniversaire'],
        ['chella_recent_gateau_25', 'Bento cake', 'anniversaire'],
        ['chella_recent_gateau_21', 'Gâteau fleurs bleues', 'anniversaire'],
        ['chella_recent_gateau_22', 'Gâteau lavande', 'anniversaire'],
        ['chella_recent_gateau_20', 'Gâteau rosaces café', 'anniversaire'],
        ['chella_recent_gateau_15', 'Gâteau chocolat « Pour le plaisir »', null],
        ['chella_recent_gateau_04', 'Gâteau « 30 ans »', 'anniversaire'],
        ['chella_recent_gateau_06', 'Gâteau blanc et bleu', 'anniversaire'],
        ['chella_recent_gateau_08', 'Commande groupée de gâteaux', 'anniversaire'],
        ['chella_recent_petit-four_09', 'Plateaux de petits fours et gâteau', null],
        ['chella_recent_petit-four_10', 'Viennoiseries et mini pizzas', null],
        ['chella_recent_petit-four_07', 'Boîtes de petits fours', null],
        ['chella_recent_petit-four_08', 'Mini pizzas', null],
        ['chella_recent_petit-four_06', 'Roulés aux saucisses', null],
        ['chella_recent_petit-four_05', 'Friands à la viande', null],
        ['chella_recent_petit-four_04', 'Mini pizzas au fromage', null],
        ['chella_recent_petit-four_02', 'Croissants, friands et mini pizzas', null],
        ['chella_gateau_05', 'Gâteau doré drip chocolat', 'anniversaire'],
        ['chella_gateau_02', 'Gâteau d’anniversaire vert', 'anniversaire'],
        ['chella_gateau_04', 'Bento cake rose', 'anniversaire'],
        ['chella_gateau_03', 'Bento cake', 'anniversaire'],
        ['chella_gateau_10', 'Bento cake bleu', 'anniversaire'],
        ['chella_gateau_11', 'Bento cake « Happy birthday »', 'anniversaire'],
        ['chella_gateau_06', 'Gâteau fleurs violettes', 'anniversaire'],
        ['chella_gateau_07', 'Gâteau d’anniversaire rouge', 'anniversaire'],
        ['chella_gateau_13', 'Gâteau rosaces blanches', null],
        ['chella_gateau_14', 'Gâteau blanc', null],
        ['chella_gateau_17', 'Gâteau corail', null],
        ['chella_gateau_15', 'Gâteau rosaces rouges', 'anniversaire'],
        ['chella_gateau_19', 'Gâteau cœur « Mon amour »', null],
        ['chella_gateau_21', 'Gâteau « Bel âge »', 'anniversaire'],
        ['chella_gateau_25', 'Gâteau « 19 ans »', 'anniversaire'],
        ['chella_gateau_35', 'Gâteau café crème', 'anniversaire'],
        ['chella_gateau_32', 'Bûche aux fleurs', null],
        ['chella_gateau_37', 'Gâteau fleurs bleues', null],
        ['chella_gateau_38', 'Gâteau chocolat biscuits', 'anniversaire'],
        ['chella_gateau_39', 'Gâteau fleurs orange', 'anniversaire'],
        ['chella_gateau_40', 'Gâteau cœur', null],
        ['chella_gateau_41', 'Gâteau rouge et blanc', 'anniversaire'],
        ['chella_gateau_42', 'Gâteau « Joyeux anniversaire Papa »', 'anniversaire'],
        ['chella_gateau_43', 'Gâteau cœur orange', 'anniversaire'],
        ['chella_gateau_44', 'Gâteau fleuri', 'anniversaire'],
        ['chella_gateau_46', 'Gâteau « Maman »', 'anniversaire'],
        ['chella_gateau_50', 'Gâteau « Happy birthday »', 'anniversaire'],
    ];

    public function run(): void
    {
        $this->seedProducts();
        $this->seedCategories();
        $this->seedGallery();
    }

    private function seedProducts(): void
    {
        foreach (self::PRODUCTS as $name => $photos) {
            $product = Product::where('name', $name)->first();
            if (! $product) {
                continue;
            }

            foreach ($photos as $position => $photo) {
                $path = "products/{$product->slug}-".($position + 1);
                if ($product->images()->where('path', "{$path}.webp")->exists() || ! $this->copy($photo, "{$path}.jpg")) {
                    continue;
                }

                $product->images()->create(['path' => "{$path}.jpg", 'alt' => $name, 'position' => $position]);
            }
        }

        Product::whereIn('name', self::FEATURED)->update(['is_featured' => true]);
    }

    private function seedCategories(): void
    {
        foreach (self::CATEGORIES as $slug => $photo) {
            $category = Category::where('slug', $slug)->first();
            if (! $category || $category->image || ! $this->copy($photo, "categories/{$slug}.jpg")) {
                continue;
            }

            $category->update(['image' => "categories/{$slug}.jpg"]);
        }
    }

    private function seedGallery(): void
    {
        $events = Event::pluck('id', 'slug');

        foreach (self::GALLERY as $position => [$photo, $title, $event]) {
            if (GalleryItem::where('image', "gallery/{$photo}.webp")->exists() || ! $this->copy($photo, "gallery/{$photo}.jpg")) {
                continue;
            }

            GalleryItem::create([
                'image' => "gallery/{$photo}.jpg",
                'title' => $title,
                'event_id' => $event ? $events->get($event) : null,
                'position' => $position,
                'is_visible' => true,
            ]);
        }
    }

    /** Copie (et recadre si besoin) une photo source vers le disque public. */
    private function copy(string $photo, string $target): bool
    {
        $source = self::SOURCE."/{$photo}.jpg";
        if (! is_file($source)) {
            $this->command?->warn("Photo introuvable : {$photo}.jpg");

            return false;
        }

        $contents = isset(self::CROPS[$photo])
            ? (string) (new ImageManager(new Driver))->decodePath($source)->crop(...self::CROPS[$photo])->encode(new JpegEncoder(90))
            : file_get_contents($source);

        return Storage::disk('public')->put($target, $contents);
    }
}
