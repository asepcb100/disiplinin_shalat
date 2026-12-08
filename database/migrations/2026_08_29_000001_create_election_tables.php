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
        Schema::create('election_periods', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');
            $table->enum('status', ['draft', 'scheduled', 'ongoing', 'closed'])->default('draft');
            $table->boolean('is_active')->default(false);
            $table->foreignUuid('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index('status', 'election_periods_status_idx');
            $table->index(['start_datetime', 'end_datetime'], 'election_periods_schedule_idx');
        });

        Schema::create('election_candidates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('election_period_id')->constrained('election_periods')->cascadeOnDelete();
            $table->unsignedSmallInteger('candidate_number');
            $table->string('chairman_name', 150);
            $table->foreignUuid('chairman_student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->string('chairman_photo_path', 255)->nullable();
            $table->string('vice_chairman_name', 150);
            $table->foreignUuid('vice_chairman_student_id')->nullable()->constrained('students')->nullOnDelete();
            $table->string('vice_chairman_photo_path', 255)->nullable();
            $table->string('pair_photo_path', 255)->nullable();
            $table->text('vision');
            $table->text('mission');
            $table->string('document_path', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['election_period_id', 'candidate_number'], 'election_candidates_number_unique');
        });

        Schema::create('election_candidate_programs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('candidate_id')->constrained('election_candidates')->cascadeOnDelete();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('election_votes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('election_period_id')->constrained('election_periods')->cascadeOnDelete();
            $table->foreignUuid('candidate_id')->constrained('election_candidates')->cascadeOnDelete();
            $table->foreignUuid('voter_id')->constrained('users')->cascadeOnDelete();
            $table->string('voter_role', 50)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('voted_at')->nullable();
            $table->timestamps();

            $table->unique(['election_period_id', 'voter_id'], 'election_votes_period_voter_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('election_votes');
        Schema::dropIfExists('election_candidate_programs');
        Schema::dropIfExists('election_candidates');
        Schema::dropIfExists('election_periods');
    }
};
