<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\Student;
use App\Models\StudentGrade;
use Illuminate\Support\Collection;

class GradeService
{
    /**
     * Calculate letter grade based on score.
     */
    public function calculateLetterGrade(float $score): string
    {
        if ($score >= 90) {
            return 'A';
        }
        if ($score >= 80) {
            return 'B';
        }
        if ($score >= 70) {
            return 'C';
        }

        return 'D';
    }

    /**
     * Generate CSV content template for an exam.
     */
    public function generateCsvTemplate(Exam $exam): string
    {
        $students = Student::where('class_id', $exam->class_id)
            ->orderBy('full_name')
            ->get();

        $output = fopen('php://temp', 'r+');

        // CSV Header
        fputcsv($output, ['No', 'NIS', 'NISN', 'Nama Siswa', 'Nilai (0-100)', 'Catatan Guru']);

        $no = 1;
        foreach ($students as $student) {
            // Check if student already has a recorded grade
            $existingGrade = StudentGrade::where('exam_id', $exam->id)
                ->where('student_id', $student->id)
                ->first();

            fputcsv($output, [
                $no++,
                $student->nis ?? '',
                $student->nisn ?? '',
                $student->full_name,
                $existingGrade ? $existingGrade->score : '',
                $existingGrade ? $existingGrade->teacher_notes : '',
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv ?: '';
    }

    /**
     * Import grades from array of parsed rows or CSV.
     *
     * @param  array<int, array{nis: string, score: float|int|string, notes?: string}>  $rows
     * @return array{imported: int, errors: array<string>}
     */
    public function importGrades(Exam $exam, array $rows): array
    {
        $imported = 0;
        $errors = [];

        // Preload students of this class indexed by NIS
        $students = Student::where('class_id', $exam->class_id)
            ->get()
            ->keyBy(fn (Student $s) => trim((string) $s->nis));

        foreach ($rows as $index => $row) {
            $rowNum = $index + 2;
            $nis = trim((string) ($row['nis'] ?? ''));
            $scoreRaw = $row['score'] ?? null;
            $notes = isset($row['notes']) ? trim((string) $row['notes']) : null;

            if ($nis === '' || $scoreRaw === null || $scoreRaw === '') {
                continue;
            }

            if (! is_numeric($scoreRaw)) {
                $errors[] = "Baris {$rowNum}: Nilai untuk NIS '{$nis}' harus berupa angka.";

                continue;
            }

            $score = (float) $scoreRaw;
            if ($score < 0 || $score > 100) {
                $errors[] = "Baris {$rowNum}: Nilai ({$score}) untuk NIS '{$nis}' harus antara 0 dan 100.";

                continue;
            }

            $student = $students->get($nis);
            if (! $student) {
                $errors[] = "Baris {$rowNum}: Siswa dengan NIS '{$nis}' tidak terdaftar di kelas ini.";

                continue;
            }

            $this->saveGrade($exam, $student, $score, $notes);
            $imported++;
        }

        return [
            'imported' => $imported,
            'errors' => $errors,
        ];
    }

    /**
     * Save or update a single student grade for an exam.
     */
    public function saveGrade(Exam $exam, Student $student, float $score, ?string $notes = null): StudentGrade
    {
        $isPassed = $score >= (float) $exam->passing_grade;
        $letterGrade = $this->calculateLetterGrade($score);

        return StudentGrade::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'student_id' => $student->id,
            ],
            [
                'score' => $score,
                'letter_grade' => $letterGrade,
                'is_passed' => $isPassed,
                'final_score' => $score,
                'teacher_notes' => $notes,
            ]
        );
    }

    /**
     * Get exam grades summary for a student.
     */
    public function getStudentGradesSummary(string $studentId, ?string $academicPeriodId = null): Collection
    {
        $query = StudentGrade::with(['exam.subject', 'exam.examType', 'exam.teacher.user'])
            ->where('student_id', $studentId)
            ->whereHas('exam', function ($q) use ($academicPeriodId) {
                $q->where('status', 'published');
                if ($academicPeriodId) {
                    $q->where('academic_period_id', $academicPeriodId);
                }
            })
            ->latest('created_at');

        return $query->get();
    }
}
