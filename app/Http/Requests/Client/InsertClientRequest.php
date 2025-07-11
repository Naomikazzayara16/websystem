<?php

namespace App\Http\Requests\Client;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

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
            'company' => 'required | exists:companies,guid',
            'client_name' => 'required | string',
            'phone_number' => 'nullable',
            'email' => 'nullable | email',
            'url_legal' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];
    }

    public function attributes():array
    {
        return [
            'client_name' => 'name',
            'url_legal' => 'document legal'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed', request()->input());

        $exception->redirectTo = route('client-view-data');

        throw $exception;
    }
}
