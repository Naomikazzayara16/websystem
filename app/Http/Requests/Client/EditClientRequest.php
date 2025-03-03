<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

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
            'code_edit' => 'required',
            'company_guid_edit' => 'required | exists:companies,guid',
            'client_name_edit' => 'required | string',
            'phone_number_edit' => 'nullable',
            'email_edit' => 'nullable | email'
        ];
    }
}
