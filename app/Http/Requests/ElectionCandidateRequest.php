<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ElectionCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'candidate_number' => ['required', 'integer', 'min:1'],
            'chairman_name' => ['required', 'string', 'max:150'],
            'chairman_student_id' => ['nullable', 'uuid', 'exists:students,id'],
            'chairman_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'vice_chairman_name' => ['required', 'string', 'max:150'],
            'vice_chairman_student_id' => ['nullable', 'uuid', 'exists:students,id'],
            'vice_chairman_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'pair_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
            'document' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'programs' => ['nullable', 'array'],
            'programs.*.title' => ['required_with:programs', 'string', 'max:150'],
            'programs.*.description' => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'is_active' => $this->has('is_active'),
            'programs' => $this->input('programs') ?: [],
        ]);
    }
}
