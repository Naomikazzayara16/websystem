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
            'nik_edit' => 'required|string|max:255',
            'name_edit' => 'required|string|max:255',
            'birth_date_edit' => 'required',
            'religion_edit' => 'required|string|max:255',
            'gender_edit' => 'required|string|max:255',
            'address_edit' => 'nullable|string|max:255',
            'email_edit' => 'required|email',
            'phone_edit' => 'nullable|string|max:255',
            'bank_account_edit' => 'nullable|string|max:255',
            'account_number_edit' => 'nullable|string|max:15',
            'url_signature_edit' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048',
            'status_type_id_edit' => 'required|integer',
            'photo_url_edit' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048',
            'url_document_edit' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];
    }

    public function attributes(): array
    {
        return [
            'nik_edit' => 'nip',
            'name_edit' => 'name',
            'department_guid_edit' => 'department',
            'office_guid_edit' => 'office',
            'position_guid_edit' => 'position',
            'division_guid_edit' => 'division',
            'role_guid_edit' => 'role',
            'birth_date_edit' => 'birth date',
            'religion_edit' => 'religion',
            'gender_edit' => 'gender',
            'address_edit' => 'address',
            'is_main_address_edit' => 'is main addres',
            'email_edit' => 'email',
            'phone_edit' => 'phone',
            'bank_account_edit' => 'bank account',
            'account_number_edit' => 'account number',
            'signature_url_edit' => 'signature url',
            'status_type_id_edit' => 'type',
            'photo_url_edit' => 'photo url',
            'url_document_edit' => 'url document'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = route('employee-view-data');

        throw $exception;
    }
}
