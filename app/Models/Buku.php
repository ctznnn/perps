<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Buku extends Model
{
    
    protected $table = 'buku';
    protected $fillable = [
        'category_id', 'shelf_id', 'isbn', 'title', 'slug',
        'author', 'publisher', 'publication_year', 'description',
        'cover', 'language', 'pages', 'stock', 'available_stock', 'status', 'is_featured',
    ];

    public function getCoverUrlAttribute(): ?string
    {
        if (empty($this->cover)) {
            return null;
        }

        if (preg_match('/^(https?:)?\/\//i', $this->cover) || str_starts_with($this->cover, 'data:')) {
            return $this->cover;
        }

        return asset('storage/' . ltrim(preg_replace('#^(?:/)?storage/#', '', $this->cover), '/'));
    }

    // Relasi
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'category_id');
    }

    public function rak()
    {
        return $this->belongsTo(Rak::class, 'shelf_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'buku_id');
    }

    public function peminjamanItems()
    {
        return $this->hasMany(PeminjamanItem::class, 'buku_id');
    }
}
