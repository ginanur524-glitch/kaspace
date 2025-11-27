<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class Pemasukan extends Model
{
    use HasFactory;

    protected $table = 'pemasukan'; // <---- tambahkan ini
    protected $fillable = [
        'nama_siswa',
        'jumlah',
        'metode_pembayaran',
        'tanggal',
        'bukti'
    ];
}
