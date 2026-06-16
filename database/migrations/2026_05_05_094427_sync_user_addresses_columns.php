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
        if (Schema::hasColumn('user_addresses', 'address_line') && ! Schema::hasColumn('user_addresses', 'full_address')) {
            Schema::table('user_addresses', function (Blueprint $table): void {
                $table->renameColumn('address_line', 'full_address');
            });
        }

        if (Schema::hasColumn('user_addresses', 'province')) {
            Schema::table('user_addresses', function (Blueprint $table): void {
                $table->dropColumn('province');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('user_addresses', 'full_address') && ! Schema::hasColumn('user_addresses', 'address_line')) {
            Schema::table('user_addresses', function (Blueprint $table): void {
                $table->renameColumn('full_address', 'address_line');
            });
        }

        if (! Schema::hasColumn('user_addresses', 'province')) {
            Schema::table('user_addresses', function (Blueprint $table): void {
                $table->string('province')->nullable()->after('city');
            });
        }
    }
};
