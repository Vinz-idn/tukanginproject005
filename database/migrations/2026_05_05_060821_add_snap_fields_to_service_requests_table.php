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
        Schema::table('service_requests', function (Blueprint $table): void {
            $table->string('midtrans_order_id')->nullable()->after('payment_status');
            $table->string('snap_token')->nullable()->after('midtrans_order_id');
            $table->string('snap_redirect_url')->nullable()->after('snap_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table): void {
            $table->dropColumn([
                'midtrans_order_id',
                'snap_token',
                'snap_redirect_url',
            ]);
        });
    }
};
