<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstimasiFkToKambingTable extends Migration
{
    public function up(): void
    {
        Schema::table('kambing', function (Blueprint $table) {
            if (!Schema::hasColumn('kambing', 'estimasi_harga_id')) {
                $table->unsignedBigInteger('estimasi_harga_id')->nullable()->after('status');
            }
            $table->foreign('estimasi_harga_id')
                ->references('id')
                ->on('estimasi_harga_jual')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('kambing', function (Blueprint $table) {
            $table->dropForeign(['estimasi_harga_id']);
            // column remains for safety, remove if desired
        });
    }
}
