<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');

            $table->string('kode_pesanan', 40)->unique();

            $table->unsignedInteger('id_reservasi')->unique();
            $table->unsignedInteger('id_diskon')->nullable();

            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('nominal_diskon', 12, 2)->default(0);
            $table->decimal('total_harga', 12, 2)->default(0);

            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->timestamp('dibuat_pada')->useCurrent();

            $table->foreign('id_reservasi')
                ->references('id_reservasi')
                ->on('reservasi');

            $table->foreign('id_diskon')
                ->references('id_diskon')
                ->on('diskon');
        });

        DB::statement("
            ALTER TABLE pesanan
            ADD CONSTRAINT chk_pesanan_harga
            CHECK (
                subtotal >= 0
                AND nominal_diskon >= 0
                AND total_harga >= 0
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};