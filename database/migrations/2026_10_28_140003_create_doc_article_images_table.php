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
        Schema::create('doc_article_images', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('doc_article_id');
            $table->string('image_path', 255);
            $table->string('caption', 255)->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->index('doc_article_id');
            $table->index('order');
        });

        try {
            Schema::table('doc_article_images', function (Blueprint $table) {
                $table->foreign('doc_article_id')->references('id')->on('doc_articles')->cascadeOnDelete();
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
        Schema::dropIfExists('doc_article_images');
    }
};
