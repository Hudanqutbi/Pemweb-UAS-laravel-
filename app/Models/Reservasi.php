<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $primaryKey = 'id_reservasi';

    public $timestamps = false;

    protected $fillable = [
        'kode_reservasi',
        'id_pelanggan',
        'id_meja',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'jumlah_orang',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah_orang' => 'integer',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(
            Pelanggan::class,
            'id_pelanggan',
            'id_pelanggan'
        );
    }

    public function meja(): BelongsTo
    {
        return $this->belongsTo(
            Meja::class,
            'id_meja',
            'id_meja'
        );
    }

    public function pesanan(): HasOne
    {
        return $this->hasOne(
            Pesanan::class,
            'id_reservasi',
            'id_reservasi'
        );
    }
}