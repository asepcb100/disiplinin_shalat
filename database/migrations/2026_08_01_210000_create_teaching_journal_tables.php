<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teaching_journals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('schedule_entry_id')->nullable()->constrained('schedule_entries')->nullOnDelete()->comment('FK ke schedule_entries — auto-isi kelas/mapel/jam jika mengajar sesuai jadwal');
            $table->foreignUuid('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignUuid('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignUuid('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignUuid('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignUuid('time_slot_id')->nullable()->constrained('time_slots')->nullOnDelete()->comment('jam ke berapa');
            $table->date('date');
            $table->text('standar_kompetensi')->nullable();
            $table->text('kompetensi_dasar')->nullable();
            $table->text('materi')->comment('ringkasan materi/topik yang disampaikan');
            $table->text('catatan')->nullable()->comment('kendala atau hal khusus selama pelajaran');
            $table->timestamps();

            $table->index(['teacher_id', 'date'], 'tj_teacher_date_idx');
            $table->index(['class_id', 'subject_id', 'academic_year_id'], 'tj_class_subject_idx');
        });

        Schema::create('journal_attendances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('teaching_journal_id')->constrained('teaching_journals')->cascadeOnDelete();
            $table->foreignUuid('student_id')->constrained('students')->cascadeOnDelete();
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa'])->default('hadir');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['teaching_journal_id', 'student_id'], 'ja_unique');
        });

        Schema::create('assignments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('teaching_journal_id')->constrained('teaching_journals')->cascadeOnDelete();
            $table->enum('type', ['individu', 'kelompok'])->default('individu');
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->text('group_notes')->nullable()->comment('catatan pembagian kelompok, jika type=kelompok');
            $table->date('due_date')->nullable();
            $table->string('attachment_path', 255)->nullable();
            $table->timestamps();

            $table->index('teaching_journal_id', 'assignments_journal_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('journal_attendances');
        Schema::dropIfExists('teaching_journals');
    }
};
