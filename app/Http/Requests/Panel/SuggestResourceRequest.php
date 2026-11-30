<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SuggestResourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermissionTo('resources.suggest');
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(['link', 'note'])],
            'url' => [
                Rule::requiredIf($this->input('type') === 'link'),
                'nullable', 'string', 'max:2048', 'regex:#^https?://#i',
            ],
            'body' => [Rule::requiredIf($this->input('type') === 'note'), 'nullable', 'string', 'max:2000'],
        ];
    }
}
