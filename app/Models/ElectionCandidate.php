<?php

namespace App\Models;

use Database\Factories\ElectionCandidateFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectionCandidate extends Model
{
    /** @use HasFactory<ElectionCandidateFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'election_period_id',
        'candidate_number',
        'chairman_name',
        'chairman_student_id',
        'chairman_photo_path',
        'vice_chairman_name',
        'vice_chairman_student_id',
        'vice_chairman_photo_path',
        'pair_photo_path',
        'vision',
        'mission',
        'document_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function period()
    {
        return $this->belongsTo(ElectionPeriod::class, 'election_period_id');
    }

    public function chairmanStudent()
    {
        return $this->belongsTo(Student::class, 'chairman_student_id');
    }

    public function viceChairmanStudent()
    {
        return $this->belongsTo(Student::class, 'vice_chairman_student_id');
    }

    public function programs()
    {
        return $this->hasMany(ElectionCandidateProgram::class, 'candidate_id')->orderBy('sort_order');
    }

    public function votes()
    {
        return $this->hasMany(ElectionVote::class, 'candidate_id');
    }

    public function getChairmanPhotoUrlAttribute(): ?string
    {
        return $this->chairman_photo_path ? asset('storage/'.$this->chairman_photo_path) : null;
    }

    public function getViceChairmanPhotoUrlAttribute(): ?string
    {
        return $this->vice_chairman_photo_path ? asset('storage/'.$this->vice_chairman_photo_path) : null;
    }

    public function getPairPhotoUrlAttribute(): ?string
    {
        if ($this->pair_photo_path) {
            return asset('storage/'.$this->pair_photo_path);
        }

        if ($this->chairman_photo_path && $this->vice_chairman_photo_path) {
            return null;
        }

        return $this->chairman_photo_path ? $this->chairman_photo_url : null;
    }
}
