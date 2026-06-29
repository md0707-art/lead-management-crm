<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lead_name'       => 'required|string|max:150',
            'company_name'    => 'nullable|string|max:150',
            'email'           => 'nullable|email|max:150',
            'phone'           => 'nullable|string|max:50',
            'lead_source_id'  => 'nullable|exists:lead_sources,id',
            'lead_status_id'  => 'nullable|exists:lead_statuses,id',
            'assigned_to'     => 'nullable|exists:users,id',
            'description'     => 'nullable|string',
            'expected_value'  => 'nullable|numeric',
            'address'         => 'nullable|string',
            'city'            => 'nullable|string|max:100',
            'country'         => 'nullable|string|max:100',
        ];
    }
}
