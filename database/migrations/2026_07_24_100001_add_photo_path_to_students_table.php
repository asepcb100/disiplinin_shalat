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
        // Kolom photo_path ternyata sudah ada di database,
        // jadi tidak perlu ditambahkan lagi di sini.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak perlu hapus apa-apa karena kita tidak jadi buat kolom ini di up()
    }
};
