<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\Student;
use App\Models\User;

trait FormatsStudentProfile
{
    /**
     * @return array<string, mixed>
     */
    protected function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'avatar_url' => $user->avatar_url ? asset($user->avatar_url) : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function formatStudent(Student $student): array
    {
        return [
            'id' => $student->id,
            'nis' => $student->nis,
            'nisn' => $student->nisn,
            'full_name' => $student->full_name,
            'birthplace' => $student->birthplace,
            'date_of_birth' => $student->date_of_birth?->format('Y-m-d'),
            'gender' => $student->gender,
            'class_id' => $student->class_id,
            'class_name' => $student->classRoom?->name ?? 'Belum ada kelas',
            'photo_url' => $student->photo_path ? asset('storage/'.$student->photo_path) : null,
            'parent_name' => $student->parent_name,
            'parent_phone' => $student->parent_phone,
        ];
    }
}
