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
        if (! Schema::hasColumn('worker_profiles', 'max_active_orders')) {
            Schema::table('worker_profiles', function (Blueprint $table): void {
                $table->unsignedTinyInteger('max_active_orders')->default(3)->after('starting_price');
            });
        }

        if (! Schema::hasColumn('worker_profiles', 'rating_count')) {
            Schema::table('worker_profiles', function (Blueprint $table): void {
                $table->unsignedInteger('rating_count')->default(0)->after('rating');
            });
        }

        if (! Schema::hasColumn('worker_profiles', 'gallery')) {
            Schema::table('worker_profiles', function (Blueprint $table): void {
                $table->json('gallery')->nullable()->after('photo_path');
            });
        }

        if (! Schema::hasColumn('service_requests', 'midtrans_order_id')) {
            Schema::table('service_requests', function (Blueprint $table): void {
                $table->string('midtrans_order_id')->nullable()->after('payment_status');
                $table->string('snap_token')->nullable()->after('midtrans_order_id');
                $table->string('snap_redirect_url')->nullable()->after('snap_token');
            });
        }

        if (! Schema::hasColumn('payment_transactions', 'order_id')) {
            Schema::table('payment_transactions', function (Blueprint $table): void {
                $table->string('order_id')->unique()->after('id');
                $table->foreignId('service_request_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedInteger('amount');
                $table->string('status')->default('pending');
                $table->string('payment_type')->nullable();
                $table->string('transaction_id')->nullable();
                $table->json('payload')->nullable();
            });
        }

        if (! Schema::hasColumn('worker_galleries', 'worker_profile_id')) {
            Schema::table('worker_galleries', function (Blueprint $table): void {
                $table->foreignId('worker_profile_id')->constrained()->cascadeOnDelete();
                $table->string('image_path');
                $table->string('title')->nullable();
                $table->text('description')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('worker_profiles', 'max_active_orders')) {
            Schema::table('worker_profiles', function (Blueprint $table): void {
                $table->dropColumn(['max_active_orders', 'rating_count', 'gallery']);
            });
        }

        if (Schema::hasColumn('service_requests', 'midtrans_order_id')) {
            Schema::table('service_requests', function (Blueprint $table): void {
                $table->dropColumn(['midtrans_order_id', 'snap_token', 'snap_redirect_url']);
            });
        }

        if (Schema::hasColumn('payment_transactions', 'order_id')) {
            Schema::table('payment_transactions', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('service_request_id');
                $table->dropConstrainedForeignId('user_id');
                $table->dropColumn(['order_id', 'amount', 'status', 'payment_type', 'transaction_id', 'payload']);
            });
        }

        if (Schema::hasColumn('worker_galleries', 'worker_profile_id')) {
            Schema::table('worker_galleries', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('worker_profile_id');
                $table->dropColumn(['image_path', 'title', 'description']);
            });
        }
    }
};
