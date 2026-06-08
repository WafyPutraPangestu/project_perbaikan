<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

#[Fillable([
    'brand_id',
    'user_id',
    'serial_number',
    'specifications',
    'status'
])]
class asset extends Model
{
    use HasUuids;
    public function brands(): BelongsTo
    {
        return $this->belongsTo(Brands::class, 'brand_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function tickets(): HasMany
    {
        return $this->hasMany(Tickets::class);
    }
}
