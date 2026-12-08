<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('academic_year_id') && ! $this->has('academic_period_id')) {
            $this->merge(['academic_period_id' => $this->academic_year_id]);
        }
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'uuid', 'exists:students,id'],
            'rfid_uid' => ['required', 'string', 'max:64', 'unique:student_cards,rfid_uid'],
            'academic_period_id' => ['required', 'uuid', 'exists:academic_periods,id'],
            'issued_date' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after_or_equal:issued_date'],
        ];
    }
}
