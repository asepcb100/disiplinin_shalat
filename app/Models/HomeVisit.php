<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeVisit extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'student_id',
        'related_violation_id',
        'related_sanction_id',
        'trigger_reason',
        'conducted_by',
        'companion_names',
        'planned_date',
        'visit_date',
        'address_visited',
        'family_met',
        'findings',
        'parent_response',
        'follow_up_plan',
        'status',
    ];

    protected $casts = [
        'planned_date' => 'date',
        'visit_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function violation()
    {
        return $this->belongsTo(Violation::class, 'related_violation_id');
    }

    public function sanction()
    {
        return $this->belongsTo(Sanction::class, 'related_sanction_id');
    }

    public function conductor()
    {
        return $this->belongsTo(User::class, 'conducted_by');
    }

    public function attachments()
    {
        return $this->hasMany(HomeVisitAttachment::class);
    }
}
