<?php

namespace App\Models;

use Database\Factories\StudentScholarshipFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentScholarship extends Model
{
    /** @use HasFactory<StudentScholarshipFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'scholarship_id',
        'student_id',
        'academic_year_id',
        'assistance_type',
        'amount',
        'received_date',
        'reference_number',
        'notes',
        'proof_file_path',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'received_date' => 'date',
            'amount' => 'decimal:2',
        ];
    }

    public function scholarship(): BelongsTo
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
