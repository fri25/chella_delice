<?php

namespace App\Models;

use App\Enums\QuoteStatus;
use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    protected $fillable = ['name', 'organization', 'phone', 'email', 'event_type', 'event_date', 'guests', 'budget', 'message', 'status'];

    protected function casts(): array
    {
        return ['status' => QuoteStatus::class, 'event_date' => 'date'];
    }
}
