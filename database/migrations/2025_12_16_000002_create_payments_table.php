<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penjualan_header_id');
            $table->enum('method', ['cash', 'transfer'])->default('cash');
            $table->unsignedBigInteger('payment_method_id')->nullable();
            $table->unsignedBigInteger('amount');
            $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending');
            $table->string('proof_path')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('confirmed_by')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();

            $table->foreign('penjualan_header_id')
                ->references('id')
                ->on('penjualan_header')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('payment_method_id')
                ->references('id')
                ->on('payment_methods')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->foreign('confirmed_by')
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('set null');

            $table->index(['status']);
            $table->index(['method']);
        });

        // Add payment_status to penjualan_header for quick filtering
        Schema::table('penjualan_header', function (Blueprint $table) {
            $table->enum('payment_status', ['pending', 'confirmed', 'rejected'])
                ->default('confirmed')
                ->after('total');
        });
    }

    public function down(): void
    {
        Schema::table('penjualan_header', function (Blueprint $table) {
            $table->dropColumn('payment_status');
        });
        
        Schema::dropIfExists('payments');
    }
};
