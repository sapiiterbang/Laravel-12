<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50); // BCA, BRI, Dana, etc.
            $table->enum('type', ['bank', 'ewallet']);
            $table->string('account_name', 100);
            $table->string('account_number', 50);
            $table->string('logo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed default payment methods
        DB::table('payment_methods')->insert([
            ['name' => 'BCA', 'type' => 'bank', 'account_name' => 'GoatFarm', 'account_number' => '1234567890', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BRI', 'type' => 'bank', 'account_name' => 'GoatFarm', 'account_number' => '0987654321', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BNI', 'type' => 'bank', 'account_name' => 'GoatFarm', 'account_number' => '1122334455', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mandiri', 'type' => 'bank', 'account_name' => 'GoatFarm', 'account_number' => '5544332211', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dana', 'type' => 'ewallet', 'account_name' => 'GoatFarm', 'account_number' => '08123456789', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'OVO', 'type' => 'ewallet', 'account_name' => 'GoatFarm', 'account_number' => '08123456789', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'GoPay', 'type' => 'ewallet', 'account_name' => 'GoatFarm', 'account_number' => '08123456789', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
