<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Counseling extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'counselings';

    protected $fillable = [
        'student_id',
        'academic_period_id',
        'counselor_id',
        'type',
        'subject',
        'notes',
        'follow_up_date',
        'status',
    ];

    protected $casts = [
        'follow_up_date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicPeriod(): BelongsTo
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function counselor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'open');
    }
}
