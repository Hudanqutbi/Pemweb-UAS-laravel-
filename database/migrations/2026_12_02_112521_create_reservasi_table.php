<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->increments('id_reservasi');

            $table->string('kode_reservasi', 40)->unique();

            $table->unsignedInteger('id_pelanggan');
            $table->unsignedInteger('id_meja');

            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');

            $table->integer('jumlah_orang');

            $table->enum('status', [
                'menunggu',
                'dikonfirmasi',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_pelanggan')
                ->references('id_pelanggan')
                ->on('pelanggan');

            $table->foreign('id_meja')
                ->references('id_meja')
                ->on('meja');

            $table->index(
                ['tanggal', 'jam_mulai', 'jam_selesai'],
                'idx_reservasi_jadwal'
            );

            $table->index(
                ['id_meja', 'tanggal'],
                'idx_reservasi_meja'
            );
        });

        DB::statement("
            ALTER TABLE reservasi
            ADD CONSTRAINT chk_reservasi_jumlah
            CHECK (jumlah_orang >= 1)
        ");

        DB::statement("
            ALTER TABLE reservasi
            ADD CONSTRAINT chk_reservasi_jam
            CHECK (jam_selesai > jam_mulai)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};