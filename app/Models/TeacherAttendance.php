<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherAttendance extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'teacher_user_id',
        'date',
        'status',
        'check_in_time',
        'check_out_time',
        'check_in_latitude',
        'check_in_longitude',
        'check_out_latitude',
        'check_out_longitude',
        'location_id',
        'source',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'teacher_user_id');
    }

    public function location()
    {
        return $this->belongsTo(AttendanceLocation::class);
    }

    public function hasCheckedIn(): bool
    {
        return $this->check_in_time !== null;
    }

    public function hasCheckedOut(): bool
    {
        return $this->check_out_time !== null;
    }

    /**
     * Label status presensi, mengikuti halaman Rekap Presensi Guru.
     */
    public function attendanceStatusLabel(): string
    {
        return match (true) {
            $this->hasCheckedIn() && $this->hasCheckedOut() => 'Selesai',
            $this->hasCheckedIn() => 'Belum Pulang',
            default => 'Belum Absen',
        };
    }

    /**
     * @return array{background: string, text: string}
     */
    public function attendanceStatusClasses(): array
    {
        return match (true) {
            $this->hasCheckedIn() && $this->hasCheckedOut() => ['background' => 'bg-green-50', 'text' => 'text-green-700'],
            $this->hasCheckedIn() => ['background' => 'bg-amber-50', 'text' => 'text-amber-700'],
            default => ['background' => 'bg-gray-50', 'text' => 'text-gray-600'],
        };
    }

    /**
     * Jarak dalam meter antara koordinat yang diberikan dan lokasi absen.
     */
    public function distanceToLocationInMeters(?float $latitude, ?float $longitude): ?float
    {
        if (! $this->location || $latitude === null || $longitude === null) {
            return null;
        }

        return self::haversineDistance(
            $latitude,
            $longitude,
            (float) $this->location->latitude,
            (float) $this->location->longitude
        );
    }

    public function checkInDistanceInMeters(): ?float
    {
        return $this->distanceToLocationInMeters($this->check_in_latitude, $this->check_in_longitude);
    }

    public function checkOutDistanceInMeters(): ?float
    {
        return $this->distanceToLocationInMeters($this->check_out_latitude, $this->check_out_longitude);
    }

    /**
     * Apakah jarak absen masih di dalam radius lokasi yang ditentukan.
     */
    public function isWithinRadius(?float $distance): bool
    {
        if ($distance === null || ! $this->location?->radius_meters) {
            return true;
        }

        return $distance <= (float) $this->location->radius_meters;
    }

    /**
     * Distance in meters between two GPS coordinates using the Haversine formula.
     */
    public static function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
