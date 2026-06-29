<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lead_id' => 'required|exists:leads,id',
            'contact_name' => 'required|string|max:150',
            'designation' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:50',
            'remarks' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'lead_id.required' => 'Please select a lead',
            'contact_name.required' => 'Contact name is required',
            'email.email' => 'Please enter a valid email address',
        ];
    }
}