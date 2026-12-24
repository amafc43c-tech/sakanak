<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->foreignId('apartment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product');
            $table->string('student_name')->nullable();
            $table->decimal('amount', 8, 2)->default(0);
            $table->decimal('commission', 8, 2)->default(0);
            $table->string('status', 40)->default('Awaiting Signature');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
