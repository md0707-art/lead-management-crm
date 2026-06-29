<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateLeadStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status_name'=>[
            'required',
            'string',
            'max:100',
            Rule::unique('lead_statuses')->ignore($this->route('lead_status'))],
            'description'=>'nullable|string',
            'color'=>'nullable|string|max:7',
            'is_active'=>'boolean',
        ];
    }

    public function messages():array{
        return[
            'status_name.required'=>'Status name is required',
            'status_name.unique'=>'This status name already exists',
        ];
    }
}
