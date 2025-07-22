<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;

class UpdateFileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Set to true if authorization is handled by middleware or policies.
        // You can add specific logic here if needed.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // The 'name' field is required, must be a string, and cannot exceed 255 characters.
            'name' => 'required|string|max:255',
            
        ];
    }

    protected function failedValidation(Validator $validator)
    {
    
        $guid = $this->route('guid');
        
        session()->flash('data_failed_upload_file', $this->input());

        $response = redirect()->back()
            ->withInput()
            ->withErrors($validator)
            ->with('data_failed_edit_document', [
                'guid' => $guid,
                'type' => 'file',
            ]);

        throw new ValidationException($validator, $response);
    }

}