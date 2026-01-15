<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');

            $table->unsignedBigInteger('id_kegiatan')->unique();
            $table->integer('total_peserta');
            $table->date('tanggal_laporan');
            $table->text('keterangan')->nullable();

            $table->foreign('id_kegiatan')
                  ->references('id_kegiatan')
                  ->on('kegiatan')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporan');
    }
};
