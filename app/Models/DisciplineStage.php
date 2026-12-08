<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisciplineStage extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'stage_code',
        'name',
        'min_points',
        'max_points',
        'handler_role',
        'counseling_action',
        'sanction_recommendation',
        'badge_color',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'min_points' => 'integer',
            'max_points' => 'integer',
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the matching discipline stage based on accumulated violation points.
     */
    public static function forPoints(int $points): ?self
    {
        return static::where('is_active', true)
            ->where('min_points', '<=', $points)
            ->where(function ($query) use ($points) {
                $query->whereNull('max_points')
                    ->orWhere('max_points', '>=', $points);
            })
            ->orderByDesc('min_points')
            ->first();
    }
}
