<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RewardCategory extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'code',
        'name',
        'description',
        'point_value',
        'type',
        'is_automatic',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'point_value' => 'integer',
            'is_automatic' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function rewards(): HasMany
    {
        return $this->hasMany(StudentReward::class, 'reward_category_id');
    }
}
