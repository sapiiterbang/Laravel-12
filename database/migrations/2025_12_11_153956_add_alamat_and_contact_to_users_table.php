<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAlamatAndContactToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // gunakan kolom text untuk alamat karena bisa panjang
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable()->after('email');
            }

            if (!Schema::hasColumn('users', 'nomor_contact')) {
                $table->string('nomor_contact', 50)->nullable()->after('alamat');
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'nomor_contact')) {
                $table->dropColumn('nomor_contact');
            }
            if (Schema::hasColumn('users', 'alamat')) {
                $table->dropColumn('alamat');
            }
        });
    }
}
