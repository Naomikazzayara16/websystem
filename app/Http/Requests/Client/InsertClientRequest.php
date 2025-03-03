<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class InsertClientRequest extends FormRequest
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
            'code' => 'required | unique:clients,code',
            'company_guid' => 'required | exists:companies,guid',
            'client_name' => 'required | string',
            'phone_number' => 'nullable',
            'email' => 'nullable | email'
        ];
    }
}
