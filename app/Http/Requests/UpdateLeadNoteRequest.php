<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lead_id' => 'required|exists:leads,id',
            'user_id' => 'required|exists:users,id',
            'note' => 'required|string|min:5',
        ];
    }

    public function messages(): array
    {
        return [
            'lead_id.required' => 'Please select a lead',
            'user_id.required' => 'Please select a user',
            'note.required' => 'Note content is required',
            'note.min' => 'Note must be at least 5 characters long',
        ];
    }
}