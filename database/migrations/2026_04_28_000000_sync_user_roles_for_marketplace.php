<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'user_type')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('user_type')->default(User::TYPE_CUSTOMER);
            });
        }

        DB::table('users')
            ->where('user_type', 'user')
            ->update(['user_type' => User::TYPE_CUSTOMER]);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('user_type', User::TYPE_CUSTOMER)
            ->update(['user_type' => 'user']);
    }
};
