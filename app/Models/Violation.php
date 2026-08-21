<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\ViolationObserver;

#[ObservedBy([ViolationObserver::class])]
class Violation extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'student_id',
        'violation_category_id',
        'reported_by',
        'date',
        'point_deducted',
        'description',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];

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
}
