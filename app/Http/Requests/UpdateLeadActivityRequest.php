<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lead_id' => 'required|exists:leads,id',
            'activity_type' => 'required|string|max:100',
            'activity_date' => 'required|date',
            'remarks' => 'nullable|string',
            'next_followup_date' => 'nullable|date|after_or_equal:activity_date',
        ];
    }

    public function messages(): array
    {
        return [
            'lead_id.required' => 'Please select a lead',
            'activity_type.required' => 'Activity type is required',
            'activity_date.required' => 'Activity date is required',
            'next_followup_date.after_or_equal' => 'Follow-up date must be after or equal to activity date',
        ];
    }
}