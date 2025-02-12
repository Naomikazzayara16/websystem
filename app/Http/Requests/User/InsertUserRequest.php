<?php

namespace App\Http\Requests\USer;

use Illuminate\Foundation\Http\FormRequest;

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
            'position_guid' => 'required|string|max:36|exists:positions,guid',
            'office_guid' => 'required|string|max:36|exists:offices,guid',
            'email' => 'required|email|max:255|unique:users,email',
            'status_user_id' => 'required|integer',
            'status_type_id' => 'required|integer'
        ];
    }
}
