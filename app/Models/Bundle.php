<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Bundle extends Model
{
    protected $table = 'bundle';

    protected $primaryKey = 'id_bundle';

    public $timestamps = false;

    protected $fillable = [
        'kode_bundle',
        'nama_bundle',
        'deskripsi',
        'harga_normal',
        'harga_bundle',
        'status_tersedia',
    ];

    protected function casts(): array
    {
        return [
            'harga_normal' => 'decimal:2',
            'harga_bundle' => 'decimal:2',
            'status_tersedia' => 'boolean',
        ];
    }

    public function detailBundle(): HasMany
    {
        return $this->hasMany(
            DetailBundle::class,
            'id_bundle',
            'id_bundle'
        );
    }

    public function menu(): BelongsToMany
    {
        return $this->belongsToMany(
            Menu::class,
            'detail_bundle',
            'id_bundle',
            'id_menu',
            'id_bundle',
            'id_menu'
        )->withPivot('jumlah');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_bundle',
            'id_bundle'
        );
    }
}