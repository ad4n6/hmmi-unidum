<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriKaryaIlmiah extends Model
{
    public function karya_ilmiahs(): HasMany
    {
        return $this->hasMany(KaryaIlmiah::class);
    }
}
