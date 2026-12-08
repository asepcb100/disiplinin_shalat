<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasRole('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'npsn' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'village' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:150',
            'accreditation_level' => 'nullable|in:A,B,C,Belum Terakreditasi',
            'accreditation_number' => 'nullable|string|max:50',
            'accreditation_valid_until' => 'nullable|date',
            'principal_name' => 'nullable|string|max:150',
            'principal_nip' => 'nullable|string|max:30',
            'card_template' => 'nullable|integer|in:1,2,3',

            // Image uploads
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'image_background' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'school_stamp' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'principal_signature' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }
}
