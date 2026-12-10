<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meja', function (Blueprint $table) {
            $table->increments('id_meja');
            $table->string('nomor_meja', 20)->unique();

            $table->enum('jenis_meja', [
                'Indoor',
                'Outdoor',
                'Bar Table',
                'VIP'
            ]);

            $table->integer('kapasitas_min')->default(1);
            $table->integer('kapasitas_max');
            $table->boolean('status_aktif')->default(true);
        });

        DB::statement("
            ALTER TABLE meja
            ADD CONSTRAINT chk_meja_min
            CHECK (kapasitas_min >= 1)
        ");

        DB::statement("
            ALTER TABLE meja
            ADD CONSTRAINT chk_meja_max
            CHECK (kapasitas_max >= kapasitas_min)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('meja');
    }
};