<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Diskon extends Model
{
    protected $table = 'diskon';

    protected $primaryKey = 'id_diskon';

    public $timestamps = false;

    protected $fillable = [
        'nama_diskon',
        'minimal_orang',
        'persentase_diskon',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'minimal_orang' => 'integer',
            'persentase_diskon' => 'decimal:2',
            'status_aktif' => 'boolean',
        ];
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(
            Pesanan::class,
            'id_diskon',
            'id_diskon'
        );
    }
}