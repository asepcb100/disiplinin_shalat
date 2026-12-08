<?php

namespace App\Models;

use App\Observers\SanctionObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([SanctionObserver::class])]
class Sanction extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'student_id',
        'violation_id',
        'sanction_type',
        'sanction_date',
        'handled_by',
        'notes',
        'status',
    ];

    protected $casts = [
        'sanction_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function homeVisits()
    {
        return $this->hasMany(HomeVisit::class, 'related_sanction_id');
    }

    public function violation()
    {
        return $this->belongsTo(Violation::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
