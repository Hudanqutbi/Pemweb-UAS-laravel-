<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailBundle extends Model
{
    protected $table = 'detail_bundle';

    protected $primaryKey = 'id_detail_bundle';

    public $timestamps = false;

    protected $fillable = [
        'id_bundle',
        'id_menu',
        'jumlah',
    ];

    public function bundle(): BelongsTo
    {
        return $this->belongsTo(
            Bundle::class,
            'id_bundle',
            'id_bundle'
        );
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(
            Menu::class,
            'id_menu',
            'id_menu'
        );
    }
}