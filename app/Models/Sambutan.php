<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sambutan extends Model
{
    public function organisasi(): BelongsTo
    {
        return $this->belongsTo(Organisasi::class);
    }
}
