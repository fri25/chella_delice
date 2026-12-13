<?php

namespace App\Models;

use App\Enums\BlockedDateReason;
use Illuminate\Database\Eloquent\Model;

class BlockedDate extends Model
{
    protected $fillable = ['date', 'reason', 'note'];

    protected function casts(): array
    {
        return ['date' => 'date', 'reason' => BlockedDateReason::class];
    }
}
