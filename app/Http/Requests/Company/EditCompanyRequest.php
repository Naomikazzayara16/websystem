<?php

namespace App\Http\Requests\Company;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
            'code_edit' => [
                            'required',
                            'string',
                            Rule::unique('companies', 'code')->ignore($this->guid, 'guid'), 
                        ],
            'company_name_edit' => 'required|string',
            'institute_edit' => 'required|string',
            'address_edit' => 'required',
            'email_edit'        => [
                                    'nullable',
                                    'email',
                                    Rule::unique('companies', 'email')->ignore($this->guid, 'guid'),
                                ],
            'phone_number_edit' => 'nullable',
            'url_image_edit' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048',
            'city_edit' => 'required | exists:regions,id',
            'province_edit' => 'required | exists:regions,id',
            'country_edit' => 'required | exists:regions,id',
            'url_legal_edit' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];        
    }

    public function attributes():array
    {
        return [
            'code_edit' => 'code',
            'company_name_edit' => 'name',
            'institute_edit' => 'institute',
            'address_edit' => 'address',
            'email_edit' => 'email',
            'phone_number_edit' => 'phone number',
            'url_image_edit' => 'url image',
            'city_edit' => 'city',
            'province_edit' => 'province',
            'country_edit' => 'country',
            'url_legal_edit' => 'document legal'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = route('company-view-data');

        throw $exception;
    }
}
