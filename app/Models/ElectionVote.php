<?php

namespace App\Models;

use Database\Factories\ElectionVoteFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectionVote extends Model
{
    /** @use HasFactory<ElectionVoteFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'election_period_id',
        'candidate_id',
        'voter_id',
        'voter_role',
        'ip_address',
        'user_agent',
        'voted_at',
    ];

    protected function casts(): array
    {
        return [
            'voted_at' => 'datetime',
        ];
    }

    public function period()
    {
        return $this->belongsTo(ElectionPeriod::class, 'election_period_id');
    }

    public function candidate()
    {
        return $this->belongsTo(ElectionCandidate::class, 'candidate_id');
    }

    public function voter()
    {
        return $this->belongsTo(User::class, 'voter_id');
    }
}
