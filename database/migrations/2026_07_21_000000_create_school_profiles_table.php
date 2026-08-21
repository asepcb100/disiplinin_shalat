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
        Schema::create('school_profiles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('npsn', 20)->nullable()->comment('Nomor Pokok Sekolah Nasional');
            $table->string('name', 150);
            $table->string('logo_path', 255)->nullable();
            $table->text('address')->nullable();
            $table->string('village', 100)->nullable()->comment('kelurahan/desa');
            $table->string('district', 100)->nullable()->comment('kecamatan');
            $table->string('city', 100)->nullable()->comment('kabupaten/kota');
            $table->string('province', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('website', 150)->nullable();
            $table->enum('accreditation_level', ['A', 'B', 'C', 'Belum Terakreditasi'])->nullable();
            $table->string('accreditation_number', 50)->nullable();
            $table->date('accreditation_valid_until')->nullable();
            $table->string('school_stamp_path', 255)->nullable()->comment('gambar stempel sekolah');
            $table->string('principal_name', 150)->nullable()->comment('nama Kepala Sekolah');
            $table->string('principal_nip', 30)->nullable()->comment('NIP Kepala Sekolah, jika PNS');
            $table->string('principal_signature_path', 255)->nullable()->comment('scan tanda tangan Kepsek');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_profiles');
    }
};
