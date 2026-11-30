<?php

namespace App\Http\Requests\Panel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOpportunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermissionTo('opportunities.manage');
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'category' => ['required', Rule::in(['scholarship', 'competition', 'event'])],
            // Scholarships/competitions must have a deadline; events may omit one (spec 8.7 E2).
            'deadline_at' => [
                Rule::requiredIf(in_array($this->input('category'), ['scholarship', 'competition'], true)),
                'nullable', 'date', 'after:now',
            ],
            'event_start_at' => ['nullable', 'date', 'after_or_equal:deadline_at'],
            'location' => ['nullable', 'string', 'max:255'],
            'source_url' => ['nullable', 'string', 'max:2048', 'regex:#^https?://#i'],
            'majors' => ['nullable', 'array'],
            'majors.*' => ['string', 'exists:majors,name'],
            'interests' => ['nullable', 'array'],
            'interests.*' => ['integer', 'exists:interests,id'],
        ];
    }
}
