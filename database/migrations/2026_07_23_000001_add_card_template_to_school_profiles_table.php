<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->unsignedTinyInteger('card_template')->default(1)->after('accreditation_valid_until')
                ->comment('1=QR utama tanpa foto, 2=foto+QR+ttd kepsek, 3=foto+QR sebagai ttd kepsek');
        });
    }

    public function down(): void
    {
        Schema::table('school_profiles', function (Blueprint $table) {
            $table->dropColumn('card_template');
        });
    }
};
