<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organisasi extends Model
{
    public function sambutans(): HasMany
    {
        return $this->hasMany(Sambutan::class);
    }

    public function partners(): HasMany
    {
        return $this->hasMany(Partner::class);
    }

    public function periodes(): HasMany
    {
        return $this->hasMany(Periode::class);
    }
}
