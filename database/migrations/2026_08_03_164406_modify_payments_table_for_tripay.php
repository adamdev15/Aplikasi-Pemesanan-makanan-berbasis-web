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
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['snap_token', 'order_id_midtrans', 'response_midtrans']);
            
            $table->string('reference')->nullable()->after('transaction_id');
            $table->string('checkout_url')->nullable()->after('reference');
            $table->string('pay_code')->nullable()->after('checkout_url');
            $table->json('response_tripay')->nullable()->after('waktu_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['reference', 'checkout_url', 'pay_code', 'response_tripay']);
            
            $table->string('snap_token')->nullable();
            $table->string('order_id_midtrans')->nullable();
            $table->json('response_midtrans')->nullable();
        });
    }
};
