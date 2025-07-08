<?php

namespace App\Http\Requests\Division;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertDivisionRequest extends FormRequest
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
           'code' => 'required | unique:divisions,code',
           'division_name' => 'required',
           'department_guid' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'division_name' => 'name',
            'department_guid' => 'department',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed', request()->input());

        $exception->redirectTo = route('division-view-data');

        throw $exception;
    }
}
