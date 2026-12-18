<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 50)->default('pending')->change();
            $table->string('metode_pembayaran', 50)->nullable()->after('catatan');
            $table->timestamp('paid_at')->nullable()->after('metode_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['metode_pembayaran', 'paid_at']);
            $table->enum('status', ['pending', 'diproses', 'selesai', 'dibatalkan'])->default('pending')->change();
        });
    }
};
