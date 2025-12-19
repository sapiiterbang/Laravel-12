<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePenjualanHeaderTable extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan_header', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_penjualan', 100)->unique();
            $table->date('tanggal_penjualan');
            $table->string('nama_pembeli', 150);
            $table->string('nomor_contact', 100)->nullable();
            $table->text('alamat_pembeli')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('total')->default(0);
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('penjualan_header', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('penjualan_header');
    }
}
