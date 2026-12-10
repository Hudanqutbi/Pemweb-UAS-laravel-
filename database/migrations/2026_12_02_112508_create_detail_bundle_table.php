<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_bundle', function (Blueprint $table) {
            $table->increments('id_detail_bundle');

            $table->unsignedInteger('id_bundle');
            $table->unsignedInteger('id_menu');

            $table->integer('jumlah')->default(1);

            $table->foreign('id_bundle')
                ->references('id_bundle')
                ->on('bundle');

            $table->foreign('id_menu')
                ->references('id_menu')
                ->on('menu');

            $table->unique(['id_bundle', 'id_menu']);
        });

        DB::statement("
            ALTER TABLE detail_bundle
            ADD CONSTRAINT chk_detail_bundle_jumlah
            CHECK (jumlah >= 1)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_bundle');
    }
};