<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('kode_transaksi', 50)->unique();
            $table->dateTime('tanggal_transaksi')->useCurrent();
            $table->decimal('total_harga', 12, 2)->default(0.00);
            $table->decimal('ongkir', 12, 2)->default(0.00);
            $table->decimal('total_bayar', 12, 2)->default(0.00);
            $table->string('metode_pembayaran', 50)->nullable();
            $table->enum('status_pembayaran', ['pending', 'paid', 'failed'])->default('pending');
            $table->enum('status_pengiriman', ['menunggu', 'dikemas', 'dikirim', 'selesai'])->default('menunggu');
            $table->text('alamat_pengiriman')->nullable();
            $table->string('resi_pengiriman', 100)->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
