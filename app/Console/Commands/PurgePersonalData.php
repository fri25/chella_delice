<?php

namespace App\Console\Commands;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\QuoteRequest;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Minimisation des données (Code du numérique du Bénin) : après la durée de conservation,
 * les commandes terminées gardent leurs montants et articles (statistiques, comptabilité)
 * mais perdent tout ce qui identifie le client ; les demandes de devis sont supprimées.
 */
#[Signature('privacy:purge {--months= : Durée de conservation en mois (défaut : config shop.retention_months)} {--dry-run : Affiche le nombre d’éléments concernés sans rien modifier}')]
#[Description('Anonymise les commandes terminées et supprime les devis plus anciens que la durée de conservation')]
class PurgePersonalData extends Command
{
    public function handle(): int
    {
        $months = (int) ($this->option('months') ?: config('shop.retention_months'));

        if ($months < 1) {
            $this->error('La durée de conservation doit être d’au moins 1 mois.');

            return self::FAILURE;
        }

        $cutoff = now()->subMonths($months);

        $orders = Order::query()
            ->whereNull('anonymized_at')
            ->whereIn('status', [OrderStatus::Delivered, OrderStatus::Cancelled])
            ->where('scheduled_at', '<', $cutoff);

        $quotes = QuoteRequest::query()->where('created_at', '<', $cutoff);

        if ($this->option('dry-run')) {
            $this->info("{$orders->count()} commande(s) à anonymiser, {$quotes->count()} demande(s) de devis à supprimer (avant le {$cutoff->format('d/m/Y')}).");

            return self::SUCCESS;
        }

        $anonymized = 0;

        $orders->with('items')->chunkById(100, function ($chunk) use (&$anonymized) {
            foreach ($chunk as $order) {
                DB::transaction(fn () => $this->anonymize($order));
                $anonymized++;
            }
        });

        $deleted = $quotes->delete();

        $this->info("{$anonymized} commande(s) anonymisée(s), {$deleted} demande(s) de devis supprimée(s).");

        return self::SUCCESS;
    }

    private function anonymize(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->inspiration_photo) {
                Storage::disk('local')->delete($item->inspiration_photo);
            }

            // Le texte à écrire et le thème peuvent contenir un prénom : on ne garde que les options choisies.
            $customization = $item->customization;
            if (is_array($customization)) {
                unset($customization['message'], $customization['theme']);
            }

            $item->update(['inspiration_photo' => null, 'customization' => $customization]);
        }

        // La réponse brute de l'agrégateur contient nom, téléphone et e-mail du client.
        $order->payments()->update(['payload' => null]);

        $order->forceFill([
            'customer_name' => 'Client anonymisé',
            'customer_phone' => '',
            'customer_email' => null,
            'customer_area' => null,
            'notes' => null,
            'delivery_address' => null,
            'anonymized_at' => now(),
        ])->save();
    }
}
