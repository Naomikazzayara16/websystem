<?php

namespace App\Http\Requests\ParameterDetail;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditParameterDetailRequest extends FormRequest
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
            'order_number_edit' => 'required',
            'value1_edit' => 'required | string',
            'value2_edit' => 'nullable | string',
            'value3_edit' => 'nullable | string',
            'icon_edit' => 'nullable | string',
        ];
    }

    public function messages(): array
    {
        return [
            'order_number_edit.required' => 'The order number field is required.',
            'value1_edit.required' => 'The name field is required.',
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

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}
