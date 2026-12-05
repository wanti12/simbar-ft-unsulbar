<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'barang_id',
        'waktu_mulai',
        'batas_pengembalian',
        'waktu_pengembalian',
        'keperluan',
        'status',
        'alasan_penolakan',
        'notif_dibaca_at',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'batas_pengembalian' => 'datetime',
        'waktu_pengembalian' => 'datetime',
        'notif_dibaca_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}