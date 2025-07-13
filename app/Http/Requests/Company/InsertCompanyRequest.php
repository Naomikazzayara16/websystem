<?php

namespace App\Http\Requests\Company;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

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
            'email' => 'nullable | email | unique:companies,email',
            'phone_number' => 'nullable',
            'url_image' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048',
            'city' => 'required | exists:regions,id',
            'province' => 'required | exists:regions,id',
            'country' => 'required | exists:regions,id',
            'url_legal' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];
    }

    public function attributes(): array
    {
        return [
            'url_legal' => 'document legal'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed', request()->input());

        $exception->redirectTo = route('company-view-data');

        throw $exception;
    }
}
