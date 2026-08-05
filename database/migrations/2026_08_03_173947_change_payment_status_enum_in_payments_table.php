<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First convert to string so we can store any value
        Schema::table('payments', function (Blueprint $table) {
            $table->string('status_pembayaran')->default('pending')->change();
        });

        // Convert existing Midtrans statuses to common statuses
        DB::table('payments')->whereIn('status_pembayaran', ['settlement', 'capture'])->update(['status_pembayaran' => 'paid']);
        DB::table('payments')->whereIn('status_pembayaran', ['expire', 'cancel', 'deny', 'failure'])->update(['status_pembayaran' => 'failed']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            //
        });
    }
};
