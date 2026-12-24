<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->string('location', 80)->nullable();
            $table->string('details', 160)->nullable();
            $table->string('rooms', 60)->nullable();
            $table->string('category', 20)->default('Youth');
            $table->string('university', 80)->nullable();
            $table->string('beds_label', 80)->nullable();
            $table->decimal('price_per_bed', 8, 2)->default(0);
            $table->decimal('triple_price', 8, 2)->default(0);
            $table->decimal('double_price', 8, 2)->default(0);
            $table->date('inspection_date')->nullable();
            $table->string('status', 40)->default('Available (2 beds)');
            $table->string('review_status', 20)->default('pending');
            $table->boolean('paused')->default(false);
            $table->string('video_path')->nullable();
            $table->string('video_original_name')->nullable();
            $table->timestamps();
        });

        Schema::create('apartment_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apartment_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedTinyInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apartment_photos');
        Schema::dropIfExists('apartments');
    }
};
