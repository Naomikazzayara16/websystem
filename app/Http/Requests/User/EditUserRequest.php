<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditUserRequest extends FormRequest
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
            'guid' => 'required|string|max:36',
            'nik' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'birth_date' => 'required',
            'religion' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'is_main_address' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:15',
            'signature_url' => 'nullable|string|max:255',
            'status_type_id' => 'required|integer',
            'photo_url' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048',
            'url_document' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}
