<?php

namespace App\Http\Requests\EmployeeConfiguration;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertEmployeeConfigurationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'type' => 'required|exists:parameter_details,id',
            'value1' => 'required|string',
            'value2' => 'nullable|string',
            'description' => 'nullable'

        ];
    }

        public function messages(): array
    {
        return [
            'value1.required' => 'The name field is required.',
        ];
    }

     /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed', request()->input());

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}