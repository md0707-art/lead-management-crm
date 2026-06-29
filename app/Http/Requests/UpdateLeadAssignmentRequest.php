<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadAssignmentRequest extends FormRequest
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
            'assigned_by' => 'required|exists:users,id',
            'assigned_date' => 'required|date',
            'remarks' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'lead_id.required' => 'Please select a lead',
            'user_id.required' => 'Please select a user to assign',
            'assigned_by.required' => 'Please select who is assigning',
            'assigned_date.required' => 'Assignment date is required',
        ];
    }
}