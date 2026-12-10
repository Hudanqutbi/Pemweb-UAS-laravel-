<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bundle', function (Blueprint $table) {
            $table->increments('id_bundle');
            $table->string('kode_bundle', 10)->unique();
            $table->string('nama_bundle', 100);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_normal', 12, 2);
            $table->decimal('harga_bundle', 12, 2);
            $table->boolean('status_tersedia')->default(true);
        });

        DB::statement("
            ALTER TABLE bundle
            ADD CONSTRAINT chk_bundle_harga
            CHECK (
                harga_normal >= 0
                AND harga_bundle >= 0
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('bundle');
    }
};