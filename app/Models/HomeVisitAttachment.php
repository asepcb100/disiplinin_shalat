<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class HomeVisitAttachment extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'home_visit_id',
        'file_path',
        'file_name',
        'file_type',
    ];

    public function homeVisit()
    {
        return $this->belongsTo(HomeVisit::class);
    }
}
