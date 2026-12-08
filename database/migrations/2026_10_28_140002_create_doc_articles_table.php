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
        Schema::create('doc_articles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('category_id');
            $table->string('title', 150);
            $table->string('slug', 150)->unique();
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->string('featured_image', 255)->nullable();
            $table->string('target_role', 50)->default('semua');
            $table->string('badge', 30)->nullable();
            $table->string('keywords', 255)->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index('category_id');
            $table->index('order');
            $table->index('is_published');
            $table->index('target_role');
        });

        try {
            Schema::table('doc_articles', function (Blueprint $table) {
                $table->foreign('category_id')->references('id')->on('doc_categories')->cascadeOnDelete();
            });
        } catch (Throwable) {
            // Graceful fallback for MySQL collation mismatches
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doc_articles');
    }
};
