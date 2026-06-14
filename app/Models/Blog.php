<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Blog extends Model
{
    
    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class);
    }
    
    public function kategori_blog(): BelongsTo
    {
        return $this->belongsTo(KategoriBlog::class);
    }
    
    public function blog_dilihat_per_tanggals(): HasMany
    {
        return $this->hasMany(BlogDilihatPerTanggal::class);
    }
    
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(tag::class, 'blog_tags')->withTimestamps();
    }
}
