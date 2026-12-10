<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diskon', function (Blueprint $table) {
            $table->increments('id_diskon');
            $table->string('nama_diskon', 100);
            $table->integer('minimal_orang')->default(1);
            $table->decimal('persentase_diskon', 5, 2);
            $table->boolean('status_aktif')->default(true);
        });

        DB::statement("
            ALTER TABLE diskon
            ADD CONSTRAINT chk_diskon
            CHECK (
                minimal_orang >= 1
                AND persentase_diskon >= 0
                AND persentase_diskon <= 100
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('diskon');
    }
};