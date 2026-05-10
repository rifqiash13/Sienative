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
        Schema::create('freelancer_candidates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->text('skills')->nullable();
            $table->unsignedBigInteger('rate_min')->nullable();
            $table->unsignedBigInteger('rate_max')->nullable();
            $table->text('notes')->nullable();
            $table->string('source')->nullable(); // LinkedIn, Referral, Komunitas, dll
            $table->string('status')->default('candidate'); // candidate, hired, rejected
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('freelancer_candidates');
    }
};
