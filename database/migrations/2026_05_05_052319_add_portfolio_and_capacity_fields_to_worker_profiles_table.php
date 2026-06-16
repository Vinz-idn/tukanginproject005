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
        Schema::table('worker_profiles', function (Blueprint $table): void {
            $table->unsignedTinyInteger('max_active_orders')->default(3)->after('starting_price');
            $table->unsignedInteger('rating_count')->default(0)->after('rating');
            $table->json('gallery')->nullable()->after('photo_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('worker_profiles', function (Blueprint $table): void {
            $table->dropColumn([
                'max_active_orders',
                'rating_count',
                'gallery',
            ]);
        });
    }
};
