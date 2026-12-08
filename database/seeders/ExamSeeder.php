<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\ClassRoom;
use App\Models\Exam;
use App\Models\ExamType;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubject;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure master ExamType exists
        if (ExamType::count() === 0) {
            $this->call(ExamTypeSeeder::class);
        }

        // 2. Resolve Active Academic Period
        $academicPeriod = AcademicPeriod::where('is_current', true)->first()
            ?? AcademicPeriod::first();

        if (! $academicPeriod) {
            $this->command?->warn('ExamSeeder dilewati: Tidak ada AcademicPeriod yang ditemukan.');

            return;
        }

        // 3. Get available teachers, classes with students, and subjects
        $teachers = Teacher::all();
        $targetClasses = ClassRoom::has('students')->take(3)->get();
        if ($targetClasses->isEmpty()) {
            $targetClasses = ClassRoom::take(3)->get();
        }
        $subjects = Subject::all();

        if ($teachers->isEmpty() || $targetClasses->isEmpty() || $subjects->isEmpty()) {
            $this->command?->warn('ExamSeeder dilewati: Guru, Kelas, atau Mata Pelajaran belum lengkap.');

            return;
        }

        $uhType = ExamType::where('code', 'UH')->first() ?? ExamType::first();
        $utsType = ExamType::where('code', 'UTS')->first() ?? $uhType;

        // Ensure teacher subject mappings exist for realistic teacher assignments
        $teacherIndex = 0;
        foreach ($subjects->take(6) as $subject) {
            $assignedTeacher = $teachers[$teacherIndex % $teachers->count()];
            $teacherIndex++;

            foreach ($targetClasses as $class) {
                TeacherSubject::firstOrCreate([
                    'teacher_id' => $assignedTeacher->id,
                    'subject_id' => $subject->id,
                    'class_room_id' => $class->id,
                ], [
                    'hours' => $subject->hours_per_week ?? 4,
                ]);
            }
        }

        // 4. Create exams for each class and selected core subjects
        $coreSubjects = $subjects->take(4); // e.g. Matematika, IPA, IPS, BIN

        $examTemplates = [
            [
                'type' => $uhType,
                'title_prefix' => 'Ulangan Harian 1',
                'topic' => 'Pemahaman Konsep & Teori Dasar',
                'days_ago' => 25,
                'passing_grade' => 75.0,
                'status' => 'published',
            ],
            [
                'type' => $uhType,
                'title_prefix' => 'Ulangan Harian 2',
                'topic' => 'Penerapan Soal & Analisis Studi Kasus',
                'days_ago' => 12,
                'passing_grade' => 75.0,
                'status' => 'published',
            ],
            [
                'type' => $utsType,
                'title_prefix' => 'Penilaian Tengah Semester (PTS)',
                'topic' => 'Capaian Pembelajaran Tengah Semester',
                'days_ago' => 3,
                'passing_grade' => 75.0,
                'status' => 'published',
            ],
        ];

        $notesGreat = [
            'Sangat baik, penguasaan materi luar biasa!',
            'Hasil sangat memuaskan, pertahankan prestasimu.',
            'Luar biasa! Pemahaman konsep sangat matang.',
            'Pertahankan konsistensi dan ketelitian belajarmu.',
        ];

        $notesGood = [
            'Bagus, tingkatkan lagi ketelitian dalam menjawab.',
            'Sudah menguasai materi dengan baik, terus berlatih.',
            'Hasil memuaskan, aktiflah dalam diskusi kelas.',
            'Bagus, pertahankan fokus dan konsistensi.',
        ];

        $notesPass = [
            'Cukup baik, sudah memenuhi KKM. Tingkatkan belajar mandiri.',
            'Tuntas KKM. Perlu lebih teliti dan jangan terburu-buru.',
            'Cukup, perbanyak latihan soal di rumah.',
        ];

        $notesRemedial = [
            'Nilai belum mencapai KKM. Wajib mengikuti program remedial.',
            'Perlu bimbingan dan penjelasan ulang materi tertentu.',
            'Belum tuntas KKM. Harap konsultasi dengan guru pengampu.',
        ];

        foreach ($targetClasses as $class) {
            $students = Student::where('class_id', $class->id)->get();

            if ($students->isEmpty()) {
                continue;
            }

            foreach ($coreSubjects as $subject) {
                // Find teacher assigned to this subject & class, or fallback
                $teacherSubject = TeacherSubject::where('subject_id', $subject->id)
                    ->where('class_room_id', $class->id)
                    ->first();

                $teacher = $teacherSubject?->teacher ?? $teachers->first();

                foreach ($examTemplates as $tmpl) {
                    $examDate = Carbon::now()->subDays($tmpl['days_ago'])->toDateString();
                    $title = "{$tmpl['title_prefix']} - {$subject->name}";

                    $exam = Exam::firstOrCreate([
                        'academic_period_id' => $academicPeriod->id,
                        'class_id' => $class->id,
                        'subject_id' => $subject->id,
                        'teacher_id' => $teacher->id,
                        'exam_type_id' => $tmpl['type']->id,
                        'title' => $title,
                    ], [
                        'exam_date' => $examDate,
                        'passing_grade' => $tmpl['passing_grade'],
                        'max_score' => 100.0,
                        'description' => "Materi: {$tmpl['topic']}. Evaluasi kompetensi siswa.",
                        'status' => $tmpl['status'],
                    ]);

                    // Seed grades for each student in the class
                    foreach ($students as $student) {
                        // Generate realistic variation: 60 - 100
                        // Bias towards passing (75-95) with ~15% chance of below KKM (<75)
                        $rand = rand(1, 100);
                        if ($rand <= 15) {
                            $score = (float) rand(58, 73);
                        } elseif ($rand <= 50) {
                            $score = (float) rand(75, 84);
                        } elseif ($rand <= 85) {
                            $score = (float) rand(85, 94);
                        } else {
                            $score = (float) rand(95, 100);
                        }

                        // Determine letter grade
                        if ($score >= 90) {
                            $letterGrade = 'A';
                            $notes = $notesGreat[array_rand($notesGreat)];
                        } elseif ($score >= 80) {
                            $letterGrade = 'B';
                            $notes = $notesGood[array_rand($notesGood)];
                        } elseif ($score >= 70) {
                            $letterGrade = 'C';
                            $notes = $score >= $exam->passing_grade ? $notesPass[array_rand($notesPass)] : $notesRemedial[array_rand($notesRemedial)];
                        } else {
                            $letterGrade = 'D';
                            $notes = $notesRemedial[array_rand($notesRemedial)];
                        }

                        $isPassed = $score >= $exam->passing_grade;
                        $isRemedial = ! $isPassed;
                        $remedialScore = null;
                        $finalScore = $score;

                        if ($isRemedial) {
                            // Give some students completed remedial score
                            if (rand(1, 10) <= 7) {
                                $remedialScore = (float) rand(75, 78);
                                $finalScore = max($score, $remedialScore);
                                $isPassed = true;
                                $notes .= ' (Remedial tuntas: '.$remedialScore.')';
                            }
                        }

                        StudentGrade::updateOrCreate([
                            'exam_id' => $exam->id,
                            'student_id' => $student->id,
                        ], [
                            'score' => $score,
                            'letter_grade' => $letterGrade,
                            'is_passed' => $isPassed,
                            'is_remedial' => $isRemedial,
                            'remedial_score' => $remedialScore,
                            'final_score' => $finalScore,
                            'teacher_notes' => $notes,
                        ]);
                    }
                }
            }
        }
    }
}
