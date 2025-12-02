<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained()->cascadeOnDelete();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->string('payment_proof')->nullable(); // path to uploaded file
            $table->enum('status', ['pending','proses','dikirim','selesai'])->default('pending');
            $table->text('review_text')->nullable();
            $table->unsignedTinyInteger('review_rating')->nullable(); // 1..5
            $table->timestamps();

            // optional: prevent duplicate simultaneous purchases (remove if you want allow repeat)
            $table->unique(['car_id','buyer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
