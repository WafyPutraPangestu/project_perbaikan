<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class brands extends Model
{


    public function asset(): HasMany
    {
        return $this->hasMany(Asset::class);
    }
    public function tickets()
    {
        return $this->belongsToMany(Tickets::class, 'component_ticket')
            ->withPivot('quantity', 'notes')
            ->withTimestamps();
    }
}
