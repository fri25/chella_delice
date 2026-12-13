<?php

namespace App\Filament\Resources\Reviews\Pages;

use App\Enums\ReviewStatus;
use App\Filament\Resources\Reviews\ReviewResource;
use App\Models\Review;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListReviews extends ListRecords
{
    protected static string $resource = ReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Ajouter un retour client')->icon(Heroicon::OutlinedPlus),
        ];
    }

    /** « À modérer » : avis déposés sur le site ; « Publiés » : visibles sur le site. */
    public function getTabs(): array
    {
        $pending = Review::where('status', ReviewStatus::Pending)->count();

        return [
            'pending' => Tab::make('À modérer')
                ->badge($pending ?: null)->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ReviewStatus::Pending)),
            'approved' => Tab::make('Publiés')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ReviewStatus::Approved)),
            'rejected' => Tab::make('Refusés')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ReviewStatus::Rejected)),
            'all' => Tab::make('Tous'),
        ];
    }

    /** S'il reste des avis à modérer, on commence par eux ; sinon par les avis publiés. */
    public function getDefaultActiveTab(): string|int|null
    {
        return Review::where('status', ReviewStatus::Pending)->exists() ? 'pending' : 'approved';
    }
}
