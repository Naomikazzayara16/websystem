<?php

namespace App\Http\Requests\Division;

use Illuminate\Foundation\Http\FormRequest;

class EditDivisionRequest extends FormRequest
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
            'division_name_edit' => 'required',
            'department_guid_edit' => 'required'
        ];
    }
}
