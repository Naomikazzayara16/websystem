<?php

namespace App\Http\Requests\PublicHoliday;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditPublicHolidayRequest extends FormRequest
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
            'guid_edit' => 'required|exists:public_holidays,guid',
            'date_edit' => 'required|date',
            'event_edit' => 'required|string|max:100',
        ];
    }

    public function attributes(): array
    {
        return [
            'guid_edit' => 'GUID',
            'date_edit' => 'date',
            'event_edit' => 'event name',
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

        $exception->redirectTo = route('public-holiday-view-data');

        throw $exception;
    }
}