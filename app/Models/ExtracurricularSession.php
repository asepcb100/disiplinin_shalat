<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtracurricularSession extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];

    protected $casts = [
        'date' => 'date',
    ];

    public function extracurricular()
    {
        return $this->belongsTo(Extracurricular::class);
    }

    public function attendances()
    {
        return $this->hasMany(ExtracurricularAttendance::class, 'session_id');
    }

    public function images()
    {
        return $this->hasMany(ExtracurricularSessionImage::class, 'session_id');
    }
}
