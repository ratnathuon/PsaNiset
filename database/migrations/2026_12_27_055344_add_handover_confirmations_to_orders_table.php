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
        Schema::table('orders', function (Blueprint $table): void {
            $table->timestamp('buyer_handover_confirmed_at')->nullable()->after('accepted_at');
            $table->timestamp('seller_handover_confirmed_at')->nullable()->after('buyer_handover_confirmed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['buyer_handover_confirmed_at', 'seller_handover_confirmed_at']);
        });
    }
};
