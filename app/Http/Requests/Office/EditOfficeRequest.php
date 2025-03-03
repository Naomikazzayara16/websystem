<?php

namespace App\Http\Requests\Office;

use Illuminate\Foundation\Http\FormRequest;

class EditOfficeRequest extends FormRequest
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
            'office_name_edit' => 'required|string|max:100',
            'country_edit' => 'required|exists:regions,id',
            'province_edit' => 'required|exists:regions,id',
            'city_edit' => 'required|exists:regions,id',
            'address_edit' => 'required|string|max:255',
            'phone_edit' => 'nullable|string|max:20',
            'website_edit' => 'nullable|string|max:100',
            'socmed1_edit' => 'nullable|string|max:50',
            'socmed2_edit' => 'nullable|string|max:50',
            'socmed3_edit' => 'nullable|string|max:50',
            'latitude_edit' => 'required|string|max:50',
            'longitude_edit' => 'required|string|max:50'
        ];
    }
}
