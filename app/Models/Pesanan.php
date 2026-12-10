<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    public $timestamps = false;

    protected $fillable = [
        'kode_pesanan',
        'id_reservasi',
        'id_diskon',
        'subtotal',
        'nominal_diskon',
        'total_harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'nominal_diskon' => 'decimal:2',
            'total_harga' => 'decimal:2',
        ];
    }

    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(
            Reservasi::class,
            'id_reservasi',
            'id_reservasi'
        );
    }

    public function diskon(): BelongsTo
    {
        return $this->belongsTo(
            Diskon::class,
            'id_diskon',
            'id_diskon'
        );
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }
}