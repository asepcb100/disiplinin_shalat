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
        Schema::create('student_cards', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_id')->constrained()->cascadeOnDelete();
            $table->string('card_number', 30)->unique()->comment('nomor kartu tercetak, mis. 2026-0001');
            $table->string('rfid_uid', 64)->unique()->comment('UID unik dari chip RFID kartu / isi QR');
            $table->foreignUuid('academic_year_id')->constrained()->cascadeOnDelete()->comment('tahun ajaran saat diterbitkan');
            $table->date('issued_date');
            $table->date('valid_until')->comment('akhir masa berlaku');
            $table->enum('status', ['aktif', 'hilang', 'rusak', 'tidak_berlaku'])->default('aktif');
            $table->foreignUuid('replaced_by_card_id')->nullable()->constrained('student_cards')->nullOnDelete()->comment('jika kartu sudah digantikan');
            $table->timestamp('printed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_cards');
    }
};
