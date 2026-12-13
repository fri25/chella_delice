<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum OrderStatus: string implements HasColor, HasLabel
{
    case PendingPayment = 'pending_payment';
    case Received = 'received';
    case Confirmed = 'confirmed';
    case InPreparation = 'in_preparation';
    case Ready = 'ready';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PendingPayment => 'En attente de paiement',
            self::Received => 'Reçue',
            self::Confirmed => 'Confirmée',
            self::InPreparation => 'En préparation',
            self::Ready => 'Prête',
            self::Delivered => 'Livrée',
            self::Cancelled => 'Annulée',
        };
    }

    /** @return list<self> */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PendingPayment => [self::Received, self::Cancelled],
            self::Received => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::InPreparation, self::Cancelled],
            self::InPreparation => [self::Ready, self::Cancelled],
            self::Ready => [self::Delivered, self::Cancelled],
            self::Delivered, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $to): bool
    {
        return in_array($to, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return $this->allowedTransitions() === [];
    }

    /** Libellé affiché par Filament. */
    public function getLabel(): string
    {
        return $this->label();
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PendingPayment => 'gray',
            self::Received => 'warning',
            self::Confirmed => 'info',
            self::InPreparation => 'primary',
            self::Ready => 'success',
            self::Delivered => 'success',
            self::Cancelled => 'danger',
        };
    }
}
