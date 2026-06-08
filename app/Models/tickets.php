<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'asset_id',
    'technician_id',
    'subject',
    'description',
    'status',
    'priority'
])]
class tickets extends Model
{
    use HasUuids;
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
    public function tickets_logs(): HasMany
    {
        // Tambahkan 'ticket_id' sebagai parameter kedua
        return $this->hasMany(tickets_logs::class, 'ticket_id');
    }
    public function components(): BelongsToMany
    {
        return $this->belongsToMany(components::class, 'component_ticket')
            ->withPivot('quantity', 'notes')
            ->withTimestamps();
    }
}
