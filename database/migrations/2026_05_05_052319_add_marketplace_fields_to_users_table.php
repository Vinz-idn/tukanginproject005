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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone_number')->nullable()->after('email');
            $table->string('photo_path')->nullable()->after('phone_number');
            $table->decimal('customer_rating', 3, 1)->default(5.0)->after('user_type');
            $table->unsignedInteger('customer_rating_count')->default(0)->after('customer_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'phone_number',
                'photo_path',
                'customer_rating',
                'customer_rating_count',
            ]);
        });
    }
};
