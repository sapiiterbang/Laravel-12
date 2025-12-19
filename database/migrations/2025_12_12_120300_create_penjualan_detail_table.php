<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePenjualanDetailTable extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penjualan_header_id');
            $table->unsignedBigInteger('kambing_id');
            $table->unsignedBigInteger('harga_jual');
            $table->string('range_berat', 50)->nullable();
            $table->unsignedBigInteger('estimasi_harga')->nullable();
            $table->timestamps();

            $table->foreign('penjualan_header_id')
                ->references('id')
                ->on('penjualan_header')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('kambing_id')
                ->references('id')
                ->on('kambing')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('penjualan_detail', function (Blueprint $table) {
            $table->dropForeign(['penjualan_header_id']);
            $table->dropForeign(['kambing_id']);
        });
        Schema::dropIfExists('penjualan_detail');
    }
}
