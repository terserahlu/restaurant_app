<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meja extends Model
{
             
    const STATUS_TERSEDIA = 'tersedia';
    const STATUS_TIDAK_TERSEDIA = 'tidak_tersedia';
    const STATUS_DIISI = 'diisi';
    
    protected $fillable = [
        'nomer_meja',
        'kursi',
        'status',
        'grid_x',
        'grid_y',
    ];
    
    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_TERSEDIA;
    }
    
    public function isOccupied(): bool
    {
        return $this->status === self::STATUS_DIISI;
    }
    
    public function isNotAvailable(): bool
    {
        return $this->status === self::STATUS_TIDAK_TERSEDIA || $this->status === self::STATUS_DIISI;
    }

    public function hasGridPosition(): bool
    {
        return $this->grid_x !== null && $this->grid_y !== null;
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_meja');
    }
}
