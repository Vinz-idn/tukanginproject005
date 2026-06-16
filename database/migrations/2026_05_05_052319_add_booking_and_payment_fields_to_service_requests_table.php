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
            $table->foreignId('user_address_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
            $table->string('payment_method')->default('cash')->after('budget_estimate');
            $table->string('payment_status')->default('pending')->after('payment_method');
            $table->text('cancellation_reason')->nullable()->after('payment_status');
            $table->foreignId('cancelled_by')->nullable()->after('cancellation_reason')->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_address_id');
            $table->dropConstrainedForeignId('cancelled_by');
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'cancellation_reason',
            ]);
        });
    }
};
