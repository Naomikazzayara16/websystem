<?php

namespace App\Http\Requests\ProjectService;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertProjectServiceRequest extends FormRequest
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
            'project_service' => 'required | exists:parameter_details,id'
        ];
    }

    public function attributes(): array
    {
        return [
            'project_service' => 'service'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_service', request()->input());
        session()->flash('section', 'service');

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}
