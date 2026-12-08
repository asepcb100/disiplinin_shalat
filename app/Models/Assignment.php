<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'teaching_journal_id',
        'type',
        'title',
        'description',
        'group_notes',
        'due_date',
        'attachment_path',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function teachingJournal()
    {
        return $this->belongsTo(TeachingJournal::class);
    }
}
