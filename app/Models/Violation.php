<?php

namespace App\Models;

use App\Observers\ViolationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([ViolationObserver::class])]
class Violation extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'student_id',
        'violation_category_id',
        'reported_by',
        'date',
        'academic_period_id',
        'point_deducted',
        'description',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Derive the academic period from the violation date on every write.
     *
     * Resolving this in one place means the manual violation form, the automatic
     * late-arrival path and any future job all record the same semester, instead
     * of each caller having to remember to look it up. Re-resolves when the date
     * changes so an edit cannot leave a violation pointing at a stale period.
     */
    protected static function booted(): void
    {
        static::saving(function (self $violation) {
            if (! $violation->academic_period_id || $violation->isDirty('date')) {
                $foundId = AcademicPeriod::findForDate($violation->date)?->id;
                if ($foundId) {
                    $violation->academic_period_id = $foundId;
                } elseif (! $violation->academic_period_id) {
                    $violation->academic_period_id = AcademicPeriod::current()?->id;
                }
            }
        });
    }

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function images()
    {
        return $this->hasMany(ViolationImage::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function category()
    {
        return $this->belongsTo(ViolationCategory::class, 'violation_category_id');
    }

    public function homeVisits()
    {
        return $this->hasMany(HomeVisit::class, 'related_violation_id');
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function sanctions()
    {
        return $this->hasMany(Sanction::class);
    }
}
