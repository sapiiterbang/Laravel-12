<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKambingTable extends Migration
{
    public function up()
    {
        Schema::create('kambing', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kambing', 50)->unique();

            $table->unsignedBigInteger('ras_id')->nullable();
            $table->date('tanggal_masuk')->nullable();

            $table->string('range_berat', 50)->nullable();
            $table->unsignedBigInteger('harga_beli')->default(0);
            $table->string('jenis_kelamin', 50)->nullable();
            $table->string('status', 50)->default('Tersedia');

            $table->unsignedBigInteger('estimasi_harga_id')->nullable();

            $table->timestamps();

            // foreign keys
            $table->foreign('ras_id')
                ->references('id')
                ->on('ras')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            // FK estimasi_harga_id will be added in a later migration after estimasi_harga_jual table exists

            // indexes
            $table->index(['ras_id']);
            $table->index(['status']);
        });
    }

    public function down()
    {
        Schema::table('kambing', function (Blueprint $table) {
            $table->dropForeign(['ras_id']);
        });
        Schema::dropIfExists('kambing');
    }
}
