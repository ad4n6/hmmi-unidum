<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KaryaIlmiah extends Model
{
    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }
    
    public function kategori_karya_ilmiah(): BelongsTo
    {
        return $this->belongsTo(KategoriKaryaIlmiah::class);
    }
}
