<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
     protected $table = 'pengajuan';
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'book_id', 'reservation_date', 'expired_at', 'status', 'created_at',
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'expired_at' => 'date',
        'created_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'book_id');
    }
}
