<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRasTable extends Migration
{
    public function up()
    {
        Schema::create('ras', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ras', 50)->unique();
            $table->string('nama_ras', 150);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ras');
    }
}
