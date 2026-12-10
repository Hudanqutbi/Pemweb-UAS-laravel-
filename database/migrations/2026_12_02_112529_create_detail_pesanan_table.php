<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->increments('id_detail_pesanan');

            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_menu')->nullable();
            $table->unsignedInteger('id_bundle')->nullable();

            $table->integer('jumlah')->default(1);

            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal_item', 12, 2);

            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan');

            $table->foreign('id_menu')
                ->references('id_menu')
                ->on('menu');

            $table->foreign('id_bundle')
                ->references('id_bundle')
                ->on('bundle');
        });

        DB::statement("
            ALTER TABLE detail_pesanan
            ADD CONSTRAINT chk_detail_pesanan
            CHECK (
                jumlah >= 1
                AND harga_satuan >= 0
                AND subtotal_item >= 0
                AND (
                    (id_menu IS NOT NULL AND id_bundle IS NULL)
                    OR
                    (id_menu IS NULL AND id_bundle IS NOT NULL)
                )
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};