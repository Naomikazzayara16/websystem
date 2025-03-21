<?php

namespace App\Http\Requests\Company;

use Illuminate\Foundation\Http\FormRequest;

class InsertCompanyRequest extends FormRequest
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
            'code' => 'required | unique:companies,code',
            'company_name' => 'required | string',
            'institute'=> 'required | string',
            'address' => 'required' ,
            'email' => 'nullable | unique:companies,email',
            'phone_number' => 'nullable',
            'url_image' => 'nullable',
            'city' => 'required | exists:regions,id',
            'province' => 'required | exists:regions,id',
            'country' => 'required | exists:regions,id'
        ];
    }
}
