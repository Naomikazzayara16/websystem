<?php

namespace App\Http\Requests\Office;

use Illuminate\Foundation\Http\FormRequest;

class InsertOfficeRequest extends FormRequest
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
            'office_name' => 'required|string|max:100',
            'city' => 'required|string|max:20',
            'district' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'village' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:100',
            'socmed1' => 'nullable|string|max:50',
            'socmed2' => 'nullable|string|max:50',
            'socmed3' => 'nullable|string|max:50',
            'latitude' => 'required|string|max:50',
            'longitude' => 'required|string|max:50'
        ];
    }
}
