<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_visits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('student_id');
            $table->uuid('related_violation_id')->nullable();
            $table->uuid('related_sanction_id')->nullable();
            
            $table->enum('trigger_reason', [
                'poin_ambang',
                'permintaan_ortu',
                'kasus_khusus',
                'tindak_lanjut_sanksi',
                'rutin'
            ]);
            
            $table->uuid('conducted_by'); // FK to users
            $table->string('companion_names')->nullable();
            
            $table->date('planned_date');
            $table->date('visit_date')->nullable();
            $table->text('address_visited')->nullable();
            $table->string('family_met', 150)->nullable();
            
            $table->text('findings')->nullable();
            $table->text('parent_response')->nullable();
            $table->text('follow_up_plan')->nullable();
            
            $table->enum('status', ['direncanakan', 'dilaksanakan', 'dibatalkan'])->default('direncanakan');
            
            $table->timestamps();

            // Foreign keys
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('related_violation_id')->references('id')->on('violations')->onDelete('set null');
            $table->foreign('related_sanction_id')->references('id')->on('sanctions')->onDelete('set null');
            $table->foreign('conducted_by')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('home_visit_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('home_visit_id');
            $table->string('file_path');
            $table->string('file_name')->nullable();
            $table->string('file_type')->nullable(); // image/jpeg, application/pdf
            $table->timestamps();

            $table->foreign('home_visit_id')->references('id')->on('home_visits')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_visit_attachments');
        Schema::dropIfExists('home_visits');
    }
};
