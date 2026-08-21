<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Casts\Attribute;

class AcademicYear extends Model
{
    /** @use HasFactory<\Database\Factories\AcademicYearFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'year_label',
        'semester',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    protected function semester(): Attribute
    {
        return Attribute::make(
            get: fn (int $value) => $value === 1 ? 'Ganjil' : 'Genap',
            set: fn (string $value) => strtolower($value) === 'ganjil' ? 1 : 2,
        );
    }

    public function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->year_label . ' - ' . $this->semester,
        );
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
