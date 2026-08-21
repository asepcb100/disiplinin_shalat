<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extracurricular_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('extracurricular_id')->constrained('extracurriculars')->cascadeOnDelete();
            $table->date('date');
            $table->string('agenda', 255)->nullable()->comment('mis. Latihan rutin, Persiapan lomba');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['extracurricular_id', 'date'], 'sessions_extracurricular_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extracurricular_sessions');
    }
};
