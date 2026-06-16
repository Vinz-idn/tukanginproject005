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
        Schema::create('worker_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_category_id')->nullable()->constrained()->nullOnDelete();
            $table->text('bio')->nullable();
            $table->string('service_area')->nullable();
            $table->unsignedTinyInteger('years_experience')->default(0);
            $table->unsignedInteger('starting_price')->default(0);
            $table->decimal('rating', 3, 1)->default(4.8);
            $table->string('verification_status')->default('pending');
            $table->string('photo_path')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('worker_profiles');
    }
};
