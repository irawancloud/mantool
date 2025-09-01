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
        Schema::table('my_activities', function (Blueprint $table) {
            // Drop the unique constraint on project_id column
            $table->dropUnique(['project_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('my_activities', function (Blueprint $table) {
            // Re-add the unique constraint if rolling back
            $table->unique('project_id');
        });
    }
};