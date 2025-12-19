<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstimasiHargaJualTable extends Migration
{
    public function up()
    {
        Schema::create('estimasi_harga_jual', function (Blueprint $table) {
            $table->id();
            $table->string('kode_estimasi', 50)->unique();
            $table->string('range_berat', 50);
            $table->unsignedBigInteger('estimasi_harga');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('estimasi_harga_jual');
    }
}
