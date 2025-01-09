<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class ChangeProfilePictureRequest extends FormRequest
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
            'file' => [
                'required',            // File is required
                'file',                // Must be a file
                'mimes:jpg,jpeg,png',  // Only jpg, jpeg, png files
                'max:1024',            // Max file size is 1MB (1024KB)
            ],
        ];
    }

    /**
     * Get the custom error messages for validation.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'file.required' => 'The file is required.',
            'file.file' => 'The uploaded item must be a file.',
            'file.mimes' => 'The file must be a type of: jpg, jpeg, png.',
            'file.max' => 'The file size must be less than 1MB.',
        ];
    }
}
