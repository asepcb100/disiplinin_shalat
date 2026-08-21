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
        Schema::create('jabatans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('code', 30)->unique()->comment('wali_kelas, bk, waka_kesiswaan, guru_piket, dst');
            $table->string('name', 100);
            $table->boolean('is_scoped_to_class')->default(false)->comment('1 = jabatan berlaku per-kelas (mis. wali kelas)');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('teacher_jabatans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignUuid('jabatan_id')->constrained('jabatans')->cascadeOnDelete();
            $table->foreignUuid('class_id')->nullable()->constrained('classes')->cascadeOnDelete()->comment('wajib diisi jika jabatans.is_scoped_to_class = 1');
            $table->foreignUuid('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['teacher_id', 'jabatan_id', 'class_id', 'academic_year_id'], 'tj_unique');
        });

        Schema::create('jabatan_permissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('jabatan_id')->constrained('jabatans')->cascadeOnDelete();
            $table->string('permission_code', 100)->comment('mis. kelola-master-pelanggaran, catat-pelanggaran');
            $table->timestamps();

            $table->unique(['jabatan_id', 'permission_code'], 'jp_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jabatan_permissions');
        Schema::dropIfExists('teacher_jabatans');
        Schema::dropIfExists('jabatans');
    }
};
