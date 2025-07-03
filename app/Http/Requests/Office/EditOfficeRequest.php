<?php

namespace App\Http\Requests\Office;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditOfficeRequest extends FormRequest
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
            'office_name_edit' => 'required|string|max:100',
            'country_edit' => 'required|exists:regions,id',
            'province_edit' => 'required|exists:regions,id',
            'city_edit' => 'required|exists:regions,id',
            'address_edit' => 'required|string|max:255',
            'phone_edit' => 'nullable|string|max:20',
            'website_edit' => 'nullable|string|max:100',
            'socmed1_edit' => 'nullable|string|max:50',
            'socmed2_edit' => 'nullable|string|max:50',
            'socmed3_edit' => 'nullable|string|max:50',
            'latitude_edit' => 'required|string|max:50',
            'longitude_edit' => 'required|string|max:50',
            'url_image_edit' => 'nullable|image|max:2048'
        ];
    }

    public function attributes(): array
    {
        return [
            'code_edit' => 'code',
            'office_name_edit' => 'name',
            'country_edit' => 'country',
            'province_edit' => 'province',
            'city_edit' => 'city',
            'address_edit' => 'address',
            'latitude_edit' => 'latitude',
            'longitude_edit' => 'longitude',
            'url_image_edit' => 'image',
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

        $exception->redirectTo = route('office-view-data');

        throw $exception;
    }
}
