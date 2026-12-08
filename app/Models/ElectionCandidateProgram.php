<?php

namespace App\Models;

use Database\Factories\ElectionCandidateProgramFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectionCandidateProgram extends Model
{
    /** @use HasFactory<ElectionCandidateProgramFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'candidate_id',
        'title',
        'description',
        'sort_order',
    ];

    public function candidate()
    {
        return $this->belongsTo(ElectionCandidate::class, 'candidate_id');
    }
}
