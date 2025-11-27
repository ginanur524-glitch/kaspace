<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tunggakan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'tunggakans';

    // Kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'user_id',
        'tunggakan',
        'jumlah_tunggakan',
    ];

    /**
     * Relasi ke tabel users
     * Setiap tunggakan dimiliki oleh 1 user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}