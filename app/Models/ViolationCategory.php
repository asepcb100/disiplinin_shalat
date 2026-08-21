<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ViolationCategory extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'code',
        'name',
        'severity',
        'point_value',
        'description',
        'is_active',
        'is_late',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_late' => 'boolean',
    ];

    public function violations()
    {
        return $this->hasMany(Violation::class, 'violation_category_id');
    }
}
