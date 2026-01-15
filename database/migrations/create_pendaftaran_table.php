<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id('id_pendaftaran');

            $table->string('nim');
            $table->unsignedBigInteger('id_kegiatan');
            $table->dateTime('tanggal_daftar');

            $table->foreign('nim')
                  ->references('nim')
                  ->on('mahasiswa')
                  ->onDelete('cascade');

            $table->foreign('id_kegiatan')
                  ->references('id_kegiatan')
                  ->on('kegiatan')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pendaftaran');
    }
};
