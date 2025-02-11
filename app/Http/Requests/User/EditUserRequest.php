<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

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
            'birth_place' => 'required|string|max:255',
            'religion' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'address_type' => 'nullable|string|max:255',
            'village' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:5',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:15',
            'signature_url' => 'nullable|string|max:255',
            'leave_entitlement' => 'nullable|integer',
            'status_user_id' => 'required|integer',
            'status_type_id' => 'required|integer'
        ];
    }
}
