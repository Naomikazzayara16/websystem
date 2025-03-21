<?php

namespace App\Http\Requests\Company;

use Illuminate\Foundation\Http\FormRequest;

class EditCompanyRequest extends FormRequest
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
            'company_name_edit' => 'required|string',
            'institute_edit' => 'required|string',
            'address_edit' => 'required',
            'email_edit' => 'nullable|email',
            'phone_number_edit' => 'nullable',
            'url_image_edit' => 'nullable',
            'city_edit' => 'required | exists:regions,id',
            'province_edit' => 'required | exists:regions,id',
            'country_edit' => 'required | exists:regions,id'
        ];        
    }
}
