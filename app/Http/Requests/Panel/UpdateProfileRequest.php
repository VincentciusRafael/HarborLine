<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // always the current user's own profile — no :user param to compare against
    }

    public function rules(): array
    {
        return [
            'major' => ['nullable', 'string', 'exists:majors,name'],
            'year_of_study' => ['nullable', 'integer', 'min:1', 'max:4'],
            'program_track' => ['nullable', Rule::in(['regular', 'xcel_3_1'])],
            'interests' => ['nullable', 'array', 'max:10'],
            'interests.*' => ['integer', 'exists:interests,id'],
            'peer_visible' => ['boolean'],
            'contact_consent' => ['boolean'],
            'contact_method' => ['nullable', 'string', 'max:200'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // Empty string means "clear this field" (spec 8.2 P2), not "set it to an empty string".
        foreach (['major', 'program_track', 'year_of_study', 'contact_method'] as $field) {
            if ($this->input($field) === '') {
                $this->merge([$field => null]);
            }
        }

        // De-duplicate interest IDs before the max:10 check runs (spec 8.2 E3).
        $this->merge([
            'interests' => array_values(array_unique($this->input('interests', []))),
            'peer_visible' => $this->boolean('peer_visible'),
            'contact_consent' => $this->boolean('contact_consent'),
        ]);
    }
}
