<?php

namespace App\Http\Requests;

use App\Models\Extracurricular;
use Illuminate\Foundation\Http\FormRequest;

class ExtracurricularRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('extracurricular');

        return [
            'code' => ['required', 'string', 'max:20'],
            'name' => ['required', 'string', 'max:100'],
            'coach_teacher_id' => ['nullable', 'uuid', 'exists:teachers,id'],
            'schedule_day' => ['nullable', 'in:senin,selasa,rabu,kamis,jumat,sabtu,minggu'],
            'schedule_time' => ['nullable', 'date_format:H:i'],
            'location' => ['nullable', 'string', 'max:100'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    protected function prepareForValidation()
    {
        if (! $this->route('extracurricular') && ! $this->code) {
            $last = Extracurricular::orderBy('created_at', 'desc')->first();
            $nextNumber = $last ? intval(substr($last->code, -3)) + 1 : 1;
            $this->merge([
                'code' => 'EKS-'.str_pad($nextNumber, 3, '0', STR_PAD_LEFT),
            ]);
        }
    }
}
