<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


#[Fillable([
    'ticket_id',
    'status_from',
    'status_to',
    'changed_by_id',
    'notes'
])]
class tickets_logs extends Model
{
    public const UPDATED_AT = null;
    public function tickets(): BelongsTo
    {
        return $this->belongsTo(Tickets::class);
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_id');
    }
}
