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
        Schema::create('discipline_stages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('stage_code', 30)->unique();
            $table->string('name', 100);
            $table->integer('min_points')->default(0);
            $table->integer('max_points')->nullable();
            $table->string('handler_role', 150);
            $table->text('counseling_action');
            $table->string('sanction_recommendation', 150)->nullable();
            $table->string('badge_color', 30)->default('emerald');
            $table->unsignedSmallInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discipline_stages');
    }
};
