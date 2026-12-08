<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The location_id column used to be declared in the original
     * create_attendances_table migration, which ran before attendance_locations
     * existed and made a fresh MySQL install impossible. It is added here
     * instead, guarded so databases created before the split are left alone.
     */
    public function up(): void
    {
        if (Schema::hasColumn('attendances', 'location_id')) {
            return;
        }

        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignUuid('location_id')
                ->nullable()
                ->after('check_out_longitude')
                ->constrained('attendance_locations')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('attendances', 'location_id')) {
            return;
        }

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropConstrainedForeignId('location_id');
        });
    }
};
