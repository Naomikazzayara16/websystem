<?php

namespace App\Http\Requests\ProjectPlatform;

use Illuminate\Foundation\Http\FormRequest;

class EditProjectPlatformRequest extends FormRequest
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
            'project_platform_id_edit' => 'required | exists:parameter_details,id'
        ];
    }
}
