<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlatformSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('superadmin');
    }

    public function rules(): array
    {
        return [
            'platform_name' => ['nullable', 'string', 'max:100'],
            'guides_floating_button_enabled' => ['boolean'],
            'default_locale' => ['nullable', Rule::in(['id', 'en'])],
            'default_timezone' => ['nullable', 'timezone'],
            'password_min_length' => ['required', 'integer', 'min:8', 'max:128'],
            'maintenance_mode' => ['boolean'],
            'maintenance_message' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'guides_floating_button_enabled' => $this->boolean('guides_floating_button_enabled'),
            'maintenance_mode' => $this->boolean('maintenance_mode'),
        ]);
    }
}
