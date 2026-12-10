<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meja extends Model
{
    protected $table = 'meja';

    protected $primaryKey = 'id_meja';

    public $timestamps = false;

    protected $fillable = [
        'nomor_meja',
        'jenis_meja',
        'kapasitas_min',
        'kapasitas_max',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
            'kapasitas_min' => 'integer',
            'kapasitas_max' => 'integer',
        ];
    }

    public function reservasi(): HasMany
    {
        return $this->hasMany(
            Reservasi::class,
            'id_meja',
            'id_meja'
        );
    }
}