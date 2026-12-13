<?php

namespace App\Services\Media;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Throwable;

/**
 * Convertit les photos déposées en WebP (exigence : pages < 3 s en 3G) :
 *  - « grande » version, côté max 1600 px  → photo.webp
 *  - miniature, côté max 600 px          → photo-thumb.webp (grilles, panier)
 */
class ImageOptimizer
{
    public const THUMB_SUFFIX = '-thumb';

    private ImageManager $manager;

    public function __construct(private string $disk = 'public')
    {
        $this->manager = new ImageManager(new Driver);
    }

    /** Optimise l'image et renvoie le nouveau chemin (.webp). En cas d'échec, renvoie le chemin d'origine. */
    public function optimize(string $path): string
    {
        if ($path === '' || Str::endsWith($path, '.webp') || ! Storage::disk($this->disk)->exists($path)) {
            return $path;
        }

        try {
            $storage = Storage::disk($this->disk);
            $base = Str::beforeLast($path, '.');
            $quality = (int) config('shop.images.quality', 75);

            $large = $this->manager->decodeBinary($storage->get($path))->scaleDown(1600, 1600);
            $storage->put("{$base}.webp", (string) $large->encode(new WebpEncoder($quality)));

            $thumb = $this->manager->decodeBinary($storage->get($path))->scaleDown(600, 600);
            $storage->put($base.self::THUMB_SUFFIX.'.webp', (string) $thumb->encode(new WebpEncoder($quality)));

            $storage->delete($path);

            return "{$base}.webp";
        } catch (Throwable $e) {
            Log::warning("Optimisation d'image impossible pour {$path} : {$e->getMessage()}");

            return $path;
        }
    }

    /** Supprime une image et sa miniature. */
    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        Storage::disk($this->disk)->delete([$path, self::thumbPath($path)]);
    }

    public static function thumbPath(string $path): string
    {
        return Str::endsWith($path, '.webp')
            ? Str::beforeLast($path, '.webp').self::THUMB_SUFFIX.'.webp'
            : $path;
    }

    /** URL publique d'une image, en miniature si elle existe. */
    public static function url(?string $path, bool $thumb = false): ?string
    {
        if (! $path) {
            return null;
        }

        return Storage::disk('public')->url($thumb ? self::thumbPath($path) : $path);
    }
}
