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
        Schema::create('crm_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crm_lead_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['note', 'email', 'call', 'meeting', 'task'])->default('note');
            $table->text('description')->nullable();
            $table->date('activity_date')->nullable();
            $table->boolean('is_reminder')->default(false);
            $table->date('reminder_date')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_activities');
    }
};
