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
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'uuid')) {
                $table->uuid('uuid')->unique()->nullable()->after('id');
            }
            if (!Schema::hasColumn('projects', 'revenue')) {
                $table->decimal('revenue', 15, 2)->default(0)->after('sort_order');
            }
            if (!Schema::hasColumn('projects', 'deadline_date')) {
                $table->date('deadline_date')->nullable()->after('revenue');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            //
        });
    }
};
