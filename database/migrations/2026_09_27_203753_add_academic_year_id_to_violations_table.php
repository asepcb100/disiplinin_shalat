<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->foreignUuid('academic_year_id')
                ->nullable()
                ->after('date')
                ->constrained('academic_years')
                ->nullOnDelete();

            $table->index(
                ['student_id', 'academic_year_id'],
                'violations_student_year_idx'
            );
        });

        $this->backfillAcademicYearIds();
    }

    /**
     * Point every existing violation at the academic year holding its date.
     *
     * Violations used to be tied to a period only through their date, so the
     * point totals had to be recomputed against whichever year happened to be
     * active at the time. Deriving the year once, here, makes that link stable.
     */
    private function backfillAcademicYearIds(): void
    {
        $years = DB::table('academic_years')
            ->select('id', 'start_date', 'end_date')
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->orderBy('start_date')
            ->get();

        if ($years->isEmpty()) {
            return;
        }

        DB::table('violations')
            ->select('id', 'date')
            ->whereNull('academic_year_id')
            ->orderBy('id')
            ->chunk(500, function ($violations) use ($years) {
                foreach ($violations as $violation) {
                    $year = $years->first(
                        fn ($year) => $violation->date >= $year->start_date
                            && $violation->date <= $year->end_date
                    );

                    if ($year) {
                        DB::table('violations')
                            ->where('id', $violation->id)
                            ->update(['academic_year_id' => $year->id]);
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('violations', function (Blueprint $table) {
            $table->dropIndex('violations_student_year_idx');
            $table->dropConstrainedForeignId('academic_year_id');
        });
    }
};
