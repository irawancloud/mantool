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
        Schema::create('my_activities', function (Blueprint $table) {
            $table->id();
            $table->string('my_activity_id', 20);
            $table->string('activity_id', 20);
            $table->string('project_id', 20)->unique();
            $table->string('description');
            $table->string('activity_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('my_activities');
    }
};
