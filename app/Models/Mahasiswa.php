<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mahasiswa extends Model
{
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class);
    }
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
    public function karya_ilmiahs(): HasMany
    {
        return $this->hasMany(KaryaIlmiah::class);
    }
    public function kepengurusans(): HasMany
    {
        return $this->hasMany(Kepengurusan::class);
    }
}
