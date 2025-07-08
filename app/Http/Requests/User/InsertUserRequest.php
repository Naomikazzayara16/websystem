<?php

namespace App\Http\Requests\USer;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertUserRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'role_guid' => 'required|string|max:36|exists:roles,guid',
            'department_guid' => 'required|string|max:36|exists:departments,guid',
            'position_guid' => 'required|string|max:36|exists:positions,guid',
            'office_guid' => 'required|string|max:36|exists:offices,guid',
            'email' => 'required|email|max:255|unique:users,email',
            'nik' => 'required|unique:users,nik',
            'status_type_id' => 'required|integer',
            'photo_url' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048',
            'url_document' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];
    }

    public function attributes(): array
    {
        return [
            'nik' => 'nip',
            'role_guid' => 'role',
            'position_guid' => 'position',
            'office_guid' => 'office',
            'status_type_id' => 'type',
            'department_guid' => 'department',
            ''
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed', request()->input());

        $exception->redirectTo = route('employee-view-data');

        throw $exception;
    }
}
