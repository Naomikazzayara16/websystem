<?php

namespace App\Http\Requests\Office;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertOfficeRequest extends FormRequest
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
            'code' => 'required|unique:offices,code',
            'office_name' => 'required|string|max:100',
            'country' => 'required|exists:regions,id',
            'province' => 'required|exists:regions,id',
            'city' => 'required|exists:regions,id',
            'address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'village' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:100',
            'socmed1' => 'nullable|string|max:50',
            'socmed2' => 'nullable|string|max:50',
            'socmed3' => 'nullable|string|max:50',
            'latitude' => 'required|string|max:50',
            'longitude' => 'required|string|max:50',
            'url_image' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048'
        ];
    }

    public function messages(): array
    {
        return [
            'url_image.image' => 'The image must be a valid image file (jpeg, png, jpg, or svg).',
            'url_image.max' => 'The image may not be greater than 2MB.',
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

        $exception->redirectTo = route('masterdata.office.view');

        throw $exception;
    }
}
