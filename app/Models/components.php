<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'stock'])]
class components extends Model
{
    public function tickets(): BelongsToMany
    {
        return $this->belongsToMany(Tickets::class, 'component_ticket')
            ->withPivot('quantity', 'notes')
            ->withTimestamps();
    }
}
