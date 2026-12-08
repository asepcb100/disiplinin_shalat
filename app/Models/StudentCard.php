<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCard extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'student_id',
        'card_number',
        'rfid_uid',
        'academic_period_id',
        'issued_date',
        'valid_until',
        'status',
        'replaced_by_card_id',
        'printed_at',
    ];

    protected $casts = [
        'issued_date' => 'date',
        'valid_until' => 'date',
        'printed_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function getAcademicYearAttribute(): ?AcademicYear
    {
        return $this->academicPeriod?->academicYear;
    }

    public function replacementCard()
    {
        return $this->belongsTo(StudentCard::class, 'replaced_by_card_id');
    }

    public function previousCard()
    {
        return $this->hasOne(StudentCard::class, 'replaced_by_card_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    public function isActive(): bool
    {
        return $this->status === 'aktif' && $this->valid_until >= now()->startOfDay();
    }
}
