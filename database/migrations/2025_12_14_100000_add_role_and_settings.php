<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add role to users (check if columns exist first)
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('kode_user', 50)->nullable()->after('id');
                $table->string('phone', 20)->nullable()->after('email');
                $table->enum('role', ['admin', 'kasir'])->default('kasir')->after('phone');
                $table->boolean('is_active')->default(true)->after('role');
            });
        }

        // Add metode_pembayaran to penjualan_header
        if (!Schema::hasColumn('penjualan_header', 'metode_pembayaran')) {
            Schema::table('penjualan_header', function (Blueprint $table) {
                $table->enum('metode_pembayaran', ['cash', 'transfer', 'tempo'])->default('cash')->after('total');
            });
        }

        // Create settings table if not exists
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });

            // Insert default settings
            DB::table('settings')->insert([
                ['key' => 'nama_peternakan', 'value' => 'GoatFarm', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'alamat', 'value' => 'Jl. Peternakan No. 1', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'telepon', 'value' => '08123456789', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'email_notifikasi', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'notif_stok_rendah', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'notif_transaksi_baru', 'value' => '1', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'two_factor_auth', 'value' => '0', 'created_at' => now(), 'updated_at' => now()],
                ['key' => 'session_timeout', 'value' => '60', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // Update first user to admin
        DB::table('users')->where('id', 1)->update(['role' => 'admin', 'kode_user' => 'USR001']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn(['kode_user', 'phone', 'role', 'is_active']);
            });
        }

        if (Schema::hasColumn('penjualan_header', 'metode_pembayaran')) {
            Schema::table('penjualan_header', function (Blueprint $table) {
                $table->dropColumn('metode_pembayaran');
            });
        }

        Schema::dropIfExists('settings');
    }
};
