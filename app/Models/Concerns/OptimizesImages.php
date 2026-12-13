<?php

namespace App\Models\Concerns;

use App\Services\Media\ImageOptimizer;

/**
 * À l'enregistrement, convertit en WebP les attributs listés dans $optimizedImages
 * et supprime les fichiers quand l'image est remplacée ou le modèle supprimé.
 *
 * @property-read list<string> $optimizedImages
 */
trait OptimizesImages
{
    public static function bootOptimizesImages(): void
    {
        static::saving(function ($model) {
            $optimizer = app(ImageOptimizer::class);

            foreach ($model->optimizedImages as $attribute) {
                if (! $model->isDirty($attribute)) {
                    continue;
                }

                if ($old = $model->getOriginal($attribute)) {
                    $optimizer->delete($old);
                }
                if ($new = $model->getAttribute($attribute)) {
                    $model->setAttribute($attribute, $optimizer->optimize($new));
                }
            }
        });

        static::deleted(function ($model) {
            if (method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                return;
            }

            foreach ($model->optimizedImages as $attribute) {
                app(ImageOptimizer::class)->delete($model->getAttribute($attribute));
            }
        });
    }
}
