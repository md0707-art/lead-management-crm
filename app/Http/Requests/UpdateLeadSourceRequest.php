<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeadSourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'source_name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('lead_sources')->ignore($this->route('lead_source'))
            ],
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'source_name.required' => 'Source name is required',
            'source_name.unique' => 'This source name already exists',
        ];
    }
}