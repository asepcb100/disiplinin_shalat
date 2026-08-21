<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'uuid', 'exists:students,id'],
            'rfid_uid' => ['required', 'string', 'max:64', 'unique:student_cards,rfid_uid'],
            'academic_year_id' => ['required', 'uuid', 'exists:academic_years,id'],
            'issued_date' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after_or_equal:issued_date'],
        ];
    }
}
