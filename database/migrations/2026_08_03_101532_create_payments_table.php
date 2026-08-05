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
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('metode_pembayaran')->nullable();
            $table->string('snap_token')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('order_id_midtrans')->nullable();
            $table->integer('gross_amount');
            $table->enum('status_pembayaran', [
                'pending',
                'settlement',
                'capture',
                'expire',
                'cancel',
                'deny',
                'failure'
            ])->default('pending');
            $table->dateTime('waktu_pembayaran')->nullable();
            $table->json('response_midtrans')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
