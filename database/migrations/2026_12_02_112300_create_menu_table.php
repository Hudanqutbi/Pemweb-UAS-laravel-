<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->increments('id_menu');
            $table->string('kode_menu', 10)->unique();
            $table->string('nama_menu', 100);

            $table->enum('kategori', [
                'Makanan',
                'Minuman',
                'Dessert'
            ]);

            $table->decimal('harga', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->string('gambar', 255)->nullable();
            $table->boolean('status_tersedia')->default(true);
        });

        DB::statement("
            ALTER TABLE menu
            ADD CONSTRAINT chk_menu_harga
            CHECK (harga >= 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};