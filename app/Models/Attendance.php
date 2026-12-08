<?php

namespace App\Models;

use App\Observers\AttendanceObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([AttendanceObserver::class])]
class Attendance extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'student_id',
        'class_id',
        'academic_period_id',
        'date',
        'status',
        'check_in_time',
        'check_out_time',
        'time_slot_id',
        'recorded_by',
        'notes',
        'attachment_path',
        'source',
        'check_in_latitude',
        'check_in_longitude',
        'check_out_latitude',
        'check_out_longitude',
        'location_id',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function location()
    {
        return $this->belongsTo(AttendanceLocation::class);
    }

    public function setGpsCoordinates(string $latitude, string $longitude, ?string $source = null, ?AttendanceLocation $location = null): self
    {
        if ($latitude && $longitude) {
            $this->check_in_latitude = $latitude;
            $this->check_in_longitude = $longitude;
            $this->location_id = $location?->id;
            $this->source = $source ?? 'gps';
        }

        return $this;
    }

    public function setCheckOutCoordinates(string $latitude, string $longitude): self
    {
        if ($latitude && $longitude) {
            $this->check_out_latitude = $latitude;
            $this->check_out_longitude = $longitude;
        }

        return $this;
    }
}
