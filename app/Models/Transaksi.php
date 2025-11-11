<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $fillable = [
        'id_pesanan',
        'total',
        'bayar',
    ];

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan');
    }

    public function menu()
    {
        return $this->hasOneThrough(Menu::class, Pesanan::class, 'id', 'id', 'id_pesanan', 'id_menu');
    }

    public function pelanggan()
    {
        return $this->hasOneThrough(Pelanggan::class, Pesanan::class, 'id', 'id', 'id_pesanan', 'id_pelanggan');
    }

    public function meja()
    {
        return $this->hasOneThrough(Meja::class, Pesanan::class, 'id', 'id', 'id_pesanan', 'id_meja');
    }

    public function user()
    {
        return $this->hasOneThrough(User::class, Pesanan::class, 'id', 'id', 'id_pesanan', 'id_user');
    }
}
