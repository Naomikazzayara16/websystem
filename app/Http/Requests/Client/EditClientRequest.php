<?php

namespace App\Http\Requests\Client;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EditClientRequest extends FormRequest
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
                            Rule::unique('clients', 'code')->ignore($this->guid, 'guid'), 
                        ],
            'company_edit' => 'required | exists:companies,guid',
            'client_name_edit' => 'required | string',
            'phone_number_edit' => 'nullable',
            'email_edit' => 'nullable | email',
            'url_legal_edit' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];
    }

    public function attributes():array
    {
        return [
            'code_edit' => 'code',
            'company_edit' => 'company',
            'client_name_edit' => 'name',
            'email_edit' => 'email',
            'phone_number_edit' => 'phone number',
            'url_legal_edit' => 'document legal',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = route('client-view-data');

        throw $exception;
    }
}
