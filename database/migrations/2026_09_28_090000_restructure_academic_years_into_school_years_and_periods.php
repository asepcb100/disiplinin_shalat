<?php

use App\Models\AcademicPeriod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * A school year always contains two semesters.
 *
 * A year therefore becomes a single row carrying both semester windows, while
 * the individual semesters move into `academic_periods`. Every period-scoped
 * table then points at `academic_period_id` instead of `academic_year_id`,
 * because a year reference on its own can no longer say which semester a
 * class, schedule or attendance record belongs to.
 */
return new class extends Migration
{
    /**
     * Tables that must stay separable per semester.
     *
     * @var list<string>
     */
    private const PERIOD_SCOPED_TABLES = [
        'attendances',
        'classes',
        'counselings',
        'duty_schedules',
        'election_periods',
        'extracurriculars',
        'schedules',
        'student_cards',
        'student_enrollments',
        'student_extracurriculars',
        'student_points',
        'teacher_jabatans',
        'teaching_journals',
        'violations',
    ];

    /**
     * Tables whose period reference stays optional.
     *
     * @var list<string>
     */
    private const OPTIONAL_PERIOD_TABLES = [
        'duty_schedules',
        'election_periods',
    ];

    /**
     * Indexes that name `academic_year_id` and have to be rebuilt against
     * `academic_period_id`.
     *
     * MySQL silently strips a dropped column out of an index, so
     * `unique(academic_year_id, class_id)` would quietly degrade to
     * `unique(class_id)` and start rejecting every schedule after the first.
     * Each entry maps a table to the index name, whether it is unique, and the
     * surviving column order.
     *
     * @var array<string, array<string, array{unique: bool, columns: list<string>}>>
     */
    private const INDEX_TO_REBUILD = [
        'counselings' => [
            'counselings_counselor_id_academic_year_id_index' => [
                'unique' => false,
                'columns' => ['counselor_id', 'academic_period_id'],
            ],
            'counselings_student_id_academic_year_id_index' => [
                'unique' => false,
                'columns' => ['student_id', 'academic_period_id'],
            ],
        ],
        'duty_schedules' => [
            'duty_weekly_unique' => [
                'unique' => true,
                'columns' => ['teacher_id', 'day_of_week', 'shift', 'academic_period_id'],
            ],
        ],
        'extracurriculars' => [
            'extracurriculars_code_year_unique' => [
                'unique' => true,
                'columns' => ['code', 'academic_period_id'],
            ],
        ],
        'schedules' => [
            'schedules_academic_year_id_class_id_unique' => [
                'unique' => true,
                'columns' => ['academic_period_id', 'class_id'],
            ],
        ],
        'student_enrollments' => [
            'student_enrollments_academic_year_id_class_room_id_index' => [
                'unique' => false,
                'columns' => ['academic_period_id', 'class_room_id'],
            ],
            'student_enrollments_student_id_academic_year_id_unique' => [
                'unique' => true,
                'columns' => ['student_id', 'academic_period_id'],
            ],
        ],
        'student_extracurriculars' => [
            'student_extracurriculars_unique' => [
                'unique' => true,
                'columns' => ['student_id', 'extracurricular_id', 'academic_period_id'],
            ],
        ],
        'student_points' => [
            'student_points_unique' => [
                'unique' => true,
                'columns' => ['student_id', 'academic_period_id'],
            ],
        ],
        'teacher_jabatans' => [
            'tj_unique' => [
                'unique' => true,
                'columns' => ['teacher_id', 'jabatan_id', 'class_id', 'academic_period_id'],
            ],
        ],
        'teaching_journals' => [
            'tj_class_subject_idx' => [
                'unique' => false,
                'columns' => ['class_id', 'subject_id', 'academic_period_id'],
            ],
        ],
        'violations' => [
            'violations_student_year_idx' => [
                'unique' => false,
                'columns' => ['student_id', 'academic_period_id'],
            ],
        ],
    ];

    public function up(): void
    {
        $legacyYears = $this->addSemesterWindows();
        $periodsByLegacyYear = $this->createPeriods($legacyYears);

        $this->dropLegacyYearForeignKeys();
        $this->dropYearBasedIndexes();

        foreach (self::PERIOD_SCOPED_TABLES as $table) {
            $this->addPeriodColumn($table);
            $this->backfillPeriodColumn($table, $periodsByLegacyYear);
        }

        $this->dropLegacyYearColumns();
        $this->rebuildYearBasedIndexes();
        $this->collapseDuplicateYears();
        $this->enforceYearUniqueness();
        $this->tightenPeriodColumns();
    }

    /**
     * Drop the FK on academic_year_id before we drop composite indexes that
     * MySQL might use to satisfy that FK.
     */
    private function dropLegacyYearForeignKeys(): void
    {
        foreach (self::PERIOD_SCOPED_TABLES as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropForeign(['academic_year_id']);
            });
        }
    }

    public function down(): void
    {
        $legacyYearIdByPeriod = $this->rebuildLegacyYearRows();

        $this->dropPeriodBasedIndexes();

        foreach (self::PERIOD_SCOPED_TABLES as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('academic_year_id', 36)->nullable()->after('academic_period_id');
            });

            $this->backfillLegacyYearColumn($table, $legacyYearIdByPeriod);

            $this->rebuildYearIndexesIn($table, 'academic_year_id');
        }

        $this->dropPeriodColumns();
        Schema::dropIfExists('academic_periods');

        Schema::table('academic_years', function (Blueprint $table) {
            $table->dropColumn(['ganjil_start', 'ganjil_end', 'genap_start', 'genap_end']);
            $table->smallInteger('semester')->default(1);
        });

        Schema::table('academic_years', function (Blueprint $table) {
            $table->unique(['year_label', 'semester'], 'academic_years_year_label_semester_unique');
        });
    }

    /**
     * Undo the collapse by giving every period its own year row again.
     *
     * A school year holds both semester windows now, so the reverse has to fan
     * one row back out into the two rows the old schema expected. Each row keeps
     * the dates of its own period, and only the period that is currently live
     * comes back flagged as the active year.
     *
     * @return array<string, string> period id => recreated legacy year id
     */
    private function rebuildLegacyYearRows(): array
    {
        Schema::table('academic_years', function (Blueprint $table) {
            $table->smallInteger('semester')->default(1);
        });

        $legacyYearIdByPeriod = [];

        AcademicPeriod::with('academicYear')->orderBy('start_date')->each(function (AcademicPeriod $period) use (&$legacyYearIdByPeriod): void {
            $year = $period->academicYear;

            $legacyYearId = (string) Str::uuid();

            DB::table('academic_years')->insert([
                'id' => $legacyYearId,
                'year_label' => $year->year_label,
                'semester' => $period->semester,
                'start_date' => $period->start_date,
                'end_date' => $period->end_date,
                'is_active' => $period->is_current,
                'created_at' => $year->created_at,
                'updated_at' => $year->updated_at,
            ]);

            $legacyYearIdByPeriod[$period->id] = $legacyYearId;
        });

        // The windowed year rows are now redundant with the pairs above.
        DB::table('academic_years')
            ->whereNotIn('id', array_values($legacyYearIdByPeriod))
            ->whereIn('id', AcademicPeriod::withoutGlobalScopes()->pluck('academic_year_id'))
            ->delete();

        return $legacyYearIdByPeriod;
    }

    /**
     * @param  array<string, string>  $legacyYearIdByPeriod
     */
    private function backfillLegacyYearColumn(string $table, array $legacyYearIdByPeriod): void
    {
        DB::table($table)
            ->select('id', 'academic_period_id')
            ->chunkById(500, function ($rows) use ($table, $legacyYearIdByPeriod): void {
                foreach ($rows as $row) {
                    if ($legacyYearId = $legacyYearIdByPeriod[$row->academic_period_id] ?? null) {
                        DB::table($table)->where('id', $row->id)->update(['academic_year_id' => $legacyYearId]);
                    }
                }
            }, 'id');
    }

    /**
     * Rebuild the index map against a different period column, so `down()` reuses
     * the single definition in self::INDEX_TO_REBUILD instead of duplicating it.
     */
    private function rebuildYearIndexesIn(string $table, string $periodColumn): void
    {
        foreach (self::INDEX_TO_REBUILD[$table] ?? [] as $index => $definition) {
            Schema::table($table, function (Blueprint $table) use ($definition, $index, $periodColumn) {
                $columns = array_map(
                    fn (string $column): string => $column === 'academic_period_id' ? $periodColumn : $column,
                    $definition['columns'],
                );

                $definition['unique']
                    ? $table->unique($columns, $index)
                    : $table->index($columns, $index);
            });
        }
    }

    private function dropPeriodColumns(): void
    {
        foreach (self::PERIOD_SCOPED_TABLES as $table) {
            if ($this->hasPeriodForeignKey($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropForeign(['academic_period_id']);
                });
            }

            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('academic_period_id');
            });

            if (! DB::table($table)->whereNull('academic_year_id')->exists()) {
                Schema::table($table, function (Blueprint $table) {
                    $table->string('academic_year_id', 36)->nullable(false)->change();
                });
            }
        }
    }

    private function hasPeriodForeignKey(string $table): bool
    {
        return collect(Schema::getForeignKeys($table))
            ->contains(fn (array $foreign): bool => in_array('academic_period_id', $foreign['columns'], true));
    }

    /**
     * Add the four semester window columns and fold the old per-semester rows
     * into them, so one year row describes both semesters.
     *
     * @return Collection<int, object>
     */
    private function addSemesterWindows(): Collection
    {
        Schema::table('academic_years', function (Blueprint $table) {
            $table->date('ganjil_start')->nullable()->after('year_label');
            $table->date('ganjil_end')->nullable()->after('ganjil_start');
            $table->date('genap_start')->nullable()->after('ganjil_end');
            $table->date('genap_end')->nullable()->after('genap_start');
        });

        $legacyYears = DB::table('academic_years')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['id', 'year_label', 'semester', 'start_date', 'end_date', 'is_active']);

        $legacyYears
            ->groupBy('year_label')
            ->each(function ($rows): void {
                $ganjil = $rows->firstWhere('semester', 1) ?? $rows->first();
                $genap = $rows->firstWhere('semester', 2) ?? $ganjil;

                DB::table('academic_years')
                    ->where('year_label', $ganjil->year_label)
                    ->update([
                        'ganjil_start' => $ganjil->start_date,
                        'ganjil_end' => $ganjil->end_date,
                        'genap_start' => $genap->start_date,
                        'genap_end' => $genap->end_date,
                        'start_date' => $ganjil->start_date,
                        'end_date' => $genap->end_date,
                    ]);
            });

        return $legacyYears;
    }

    /**
     * Create a Ganjil and a Genap period for every year and return the mapping
     * from each legacy year row to the period it represents.
     *
     * @param  Collection<int, object>  $legacyYears
     * @return array<string, string>
     */
    private function createPeriods(Collection $legacyYears): array
    {
        Schema::create('academic_periods', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('academic_year_id')->constrained()->cascadeOnDelete();
            $table->smallInteger('semester');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->timestamps();

            $table->unique(['academic_year_id', 'semester'], 'academic_periods_year_semester_unique');
            $table->index('is_current');
        });

        $active = $legacyYears->firstWhere('is_active', 1);
        $periodsByLegacyYear = [];

        $legacyYears
            ->groupBy('year_label')
            ->each(function ($rows) use ($active, &$periodsByLegacyYear): void {
                $survivor = $rows->first();
                // The window columns were written to the table, but these rows are
                // the pre-update snapshot, so the dates come off the legacy rows
                // the periods are actually built from.
                $ganjil = $rows->firstWhere('semester', 1) ?? $survivor;
                $genap = $rows->firstWhere('semester', 2) ?? $ganjil;

                foreach ([1, 2] as $semester) {
                    $isCurrent = $active !== null
                        && $active->year_label === $survivor->year_label
                        && (int) $active->semester === $semester;

                    $period = AcademicPeriod::create([
                        'academic_year_id' => $survivor->id,
                        'semester' => $semester,
                        'start_date' => $semester === 1 ? $ganjil->start_date : $genap->start_date,
                        'end_date' => $semester === 1 ? $ganjil->end_date : $genap->end_date,
                        'is_current' => $isCurrent,
                    ]);

                    foreach ($rows as $row) {
                        if ((int) $row->semester === $semester) {
                            $periodsByLegacyYear[$row->id] = $period->id;
                        }
                    }
                }
            });

        if (! AcademicPeriod::where('is_current', true)->exists()) {
            AcademicPeriod::orderByDesc('start_date')
                ->first()
                ?->forceFill(['is_current' => true])
                ->save();
        }

        return $periodsByLegacyYear;
    }

    private function addPeriodColumn(string $table): void
    {
        Schema::table($table, function (Blueprint $table) {
            $table->uuid('academic_period_id')->nullable()->after('academic_year_id');
        });

        // SQLite cannot add a constraint to an existing table, so the foreign key
        // is only declared where the driver supports it.
        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb', 'pgsql'], true)) {
            $isOptional = in_array($table, self::OPTIONAL_PERIOD_TABLES, true);

            Schema::table($table, function (Blueprint $table) use ($isOptional) {
                $foreign = $table->foreign('academic_period_id')
                    ->references('id')
                    ->on('academic_periods');

                $isOptional ? $foreign->nullOnDelete() : $foreign->cascadeOnDelete();
            });
        }
    }

    /**
     * Take the year-based indexes apart before the column they name disappears.
     *
     * Some composite indexes (e.g. (counselor_id, academic_year_id)) have their
     * first column used by a separate FK (counselor_id → users). MySQL will not
     * let us drop the composite index while that FK still relies on it. We
     * pre-create a single-column index on the FK column, drop the composite,
     * then the rebuild step will recreate the composite with academic_period_id.
     */
    private function dropYearBasedIndexes(): void
    {
        foreach (self::INDEX_TO_REBUILD as $table => $indexes) {
            foreach (array_keys($indexes) as $index) {
                if (! $this->indexExists($table, $index)) {
                    continue;
                }

                $definition = $indexes[$index];
                $firstColumn = $definition['columns'][0] ?? null;

                // If the index is composite and its first column has a separate
                // FK (not the one we're about to drop on academic_year_id),
                // create a single-column index first so the FK stays satisfied.
                if ($firstColumn !== null && count($definition['columns']) > 1) {
                    $this->ensureSingleColumnIndexForFk($table, $firstColumn);
                }

                Schema::table($table, function (Blueprint $table) use ($index) {
                    $table->dropIndex($index);
                });
            }
        }
    }

    /**
     * If a column has a FK that is not the academic_year_id one, make sure a
     * single-column index exists on that column so MySQL doesn't block dropping
     * the composite index.
     */
    private function ensureSingleColumnIndexForFk(string $table, string $column): void
    {
        $foreignKeys = collect(Schema::getForeignKeys($table));
        $hasOtherFkOnColumn = $foreignKeys
            ->filter(fn (array $fk) => $fk['columns'] === [$column])
            ->filter(fn (array $fk) => ! Str::endsWith($fk['name'], '_academic_year_id_foreign'))
            ->isNotEmpty();

        if ($hasOtherFkOnColumn && ! $this->indexExists($table, $table.'_'.$column.'_index')) {
            Schema::table($table, function (Blueprint $table) use ($column) {
                $table->index($column);
            });
        }
    }

    private function rebuildYearBasedIndexes(): void
    {
        foreach (array_keys(self::INDEX_TO_REBUILD) as $table) {
            $this->rebuildYearIndexesIn($table, 'academic_period_id');
        }
    }

    private function dropPeriodBasedIndexes(): void
    {
        foreach (self::INDEX_TO_REBUILD as $table => $indexes) {
            foreach (array_keys($indexes) as $index) {
                if ($this->indexExists($table, $index)) {
                    Schema::table($table, function (Blueprint $table) use ($index) {
                        $table->dropIndex($index);
                    });
                }
            }
        }
    }

    private function indexExists(string $table, string $index): bool
    {
        return Schema::hasIndex($table, $index);
    }

    /**
     * Re-point each row at the period matching the semester its year row carried.
     *
     * @param  array<string, string>  $periodsByLegacyYear
     */
    private function backfillPeriodColumn(string $table, array $periodsByLegacyYear): void
    {
        DB::table($table)
            ->select('id', 'academic_year_id')
            ->chunkById(500, function ($rows) use ($table, $periodsByLegacyYear): void {
                $updates = [];

                foreach ($rows as $row) {
                    $periodId = $periodsByLegacyYear[$row->academic_year_id] ?? null;

                    if ($periodId !== null) {
                        $updates[$row->id] = $periodId;
                    }
                }

                foreach ($updates as $rowId => $periodId) {
                    DB::table($table)->where('id', $rowId)->update(['academic_period_id' => $periodId]);
                }
            }, 'id');
    }

    private function dropLegacyYearColumns(): void
    {
        foreach (self::PERIOD_SCOPED_TABLES as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('academic_year_id');
            });
        }
    }

    /**
     * Years are unique by label now, so surplus rows for the same label go away.
     * This runs after the remap, so nothing still points at them.
     */
    private function collapseDuplicateYears(): void
    {
        DB::table('academic_years')
            ->select('year_label')
            ->groupBy('year_label')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('year_label')
            ->each(function (string $label): void {
                $surplus = DB::table('academic_years')
                    ->where('year_label', $label)
                    ->orderBy('created_at')
                    ->orderBy('id')
                    ->pluck('id')
                    ->skip(1)
                    ->values();

                if ($surplus->isNotEmpty()) {
                    DB::table('academic_years')->whereIn('id', $surplus)->delete();
                }
            });
    }

    private function enforceYearUniqueness(): void
    {
        if (Schema::hasIndex('academic_years', 'academic_years_year_label_semester_unique')) {
            Schema::table('academic_years', function (Blueprint $table) {
                $table->dropIndex('academic_years_year_label_semester_unique');
            });
        }

        Schema::table('academic_years', function (Blueprint $table) {
            $table->dropColumn('semester');
        });

        Schema::table('academic_years', function (Blueprint $table) {
            $table->unique('year_label', 'academic_years_year_label_unique');
        });
    }

    /**
     * Period ownership is mandatory once the year column is gone, so any row left
     * without a period falls back to the current one before the column is locked.
     */
    private function tightenPeriodColumns(): void
    {
        $currentPeriodId = AcademicPeriod::where('is_current', true)->value('id');

        foreach (self::PERIOD_SCOPED_TABLES as $table) {
            if (in_array($table, self::OPTIONAL_PERIOD_TABLES, true)) {
                continue;
            }

            $orphans = DB::table($table)->whereNull('academic_period_id');

            if ($currentPeriodId !== null && $orphans->exists()) {
                $orphans->update(['academic_period_id' => $currentPeriodId]);
            }

            if (! DB::table($table)->whereNull('academic_period_id')->exists()) {
                Schema::table($table, function (Blueprint $table) {
                    $table->uuid('academic_period_id')->nullable(false)->change();
                });
            }
        }
    }
};
