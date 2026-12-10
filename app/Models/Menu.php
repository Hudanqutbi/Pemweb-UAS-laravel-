<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Menu extends Model
{
    protected $table = 'menu';

    protected $primaryKey = 'id_menu';

    public $timestamps = false;

    protected $fillable = [
        'kode_menu',
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
        'gambar',
        'status_tersedia',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'status_tersedia' => 'boolean',
        ];
    }

    public function detailBundle(): HasMany
    {
        return $this->hasMany(
            DetailBundle::class,
            'id_menu',
            'id_menu'
        );
    }

    public function bundle(): BelongsToMany
    {
        return $this->belongsToMany(
            Bundle::class,
            'detail_bundle',
            'id_menu',
            'id_bundle',
            'id_menu',
            'id_bundle'
        )->withPivot('jumlah');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_menu',
            'id_menu'
        );
    }
}