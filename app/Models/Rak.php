<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rak extends Model
{
    use HasFactory;

    protected $table = 'rak';

    protected $fillable = [
        'name',
        'nama',
        'kode',
        'lokasi',
        'keterangan',
    ];

    public function getNameAttribute(): ?string
    {
        return $this->attributes['name'] ?? $this->attributes['nama'] ?? null;
    }

    public function getLocationAttribute(): ?string
    {
        return $this->attributes['lokasi'] ?? null;
    }

    public function buku(): HasMany
    {
        return $this->hasMany(Buku::class, 'shelf_id');
    }
}
