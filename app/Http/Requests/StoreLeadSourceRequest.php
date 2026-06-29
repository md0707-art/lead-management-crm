<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeadSourceRequest extends FormRequest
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
            'source_name'=>'required|string|max:50|unique:lead_sources,source_name',
            'description'=>'nullable|string',
            'is_active'=>'boolean',
        ];
    }

    public function messages():array
    {
       return [
        'source_name.required'=>'source name is required',
        'source_name.unique'=>'This source name already exists',
       ];
    }
}
