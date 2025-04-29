<?php

namespace App\Http\Requests\Department;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditDepartmentRequest extends FormRequest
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
            'department_name_edit' => 'required',
            'code_edit' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'code_edit.required' => 'The code field is required.',
            'department_name_edit.required' => 'The department name field is required.'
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
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = route('masterdata.department.view');

        throw $exception;
    }
}
