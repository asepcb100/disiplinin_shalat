<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(['aktif', 'hilang', 'rusak', 'tidak_berlaku'])],
            'rfid_uid' => ['nullable', 'string', 'max:64', Rule::unique('student_cards', 'rfid_uid')->ignore($this->student_card)],
            'valid_until' => ['nullable', 'date'],
            'replaced_by_card_id' => ['nullable', 'uuid', 'exists:student_cards,id'],
            'printed_at' => ['nullable', 'date'],
        ];
    }
}
