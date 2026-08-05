<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nomor_invoice')->unique();
            $table->string('nama_penerima');
            $table->string('nomor_whatsapp');
            $table->text('alamat_pengiriman');
            $table->text('catatan')->nullable();
            $table->integer('subtotal');
            $table->integer('ongkir')->default(0);
            $table->integer('total_bayar');
            $table->enum('status_pesanan', [
                'menunggu_pembayaran', 
                'diproses', 
                'sedang_dibuat', 
                'siap_diambil', 
                'dikirim', 
                'selesai', 
                'dibatalkan'
            ])->default('menunggu_pembayaran');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
