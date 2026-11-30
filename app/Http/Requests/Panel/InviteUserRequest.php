<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InviteUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('superadmin');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:254', Rule::unique('users', 'email')],
            'major' => ['nullable', 'string', 'exists:majors,name'],
            'year_of_study' => ['nullable', 'integer', 'min:1', 'max:4'],
            'program_track' => ['nullable', Rule::in(['regular', 'xcel_3_1'])],
            'role' => ['required', Rule::in(['member', 'organizer', 'moderator'])],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
    }
}
