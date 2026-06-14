<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Periode extends Model
{
    public function organisasi(): BelongsTo
    {
        return $this->belongsTo(Organisasi::class);
    }
    
    public function kepengurusans(): HasMany
    {
        return $this->hasMany(Kepengurusan::class);
    }
}
