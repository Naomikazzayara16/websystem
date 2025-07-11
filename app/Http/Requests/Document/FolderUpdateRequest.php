<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

use Illuminate\Contracts\Validation\Validator;

class FolderUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string',
        ];
    }
    
    protected function failedValidation(Validator $validator)
    {

        $guid = $this->route('guid');
        $icon = $this->input('icon');

        $response = redirect()->back()
            ->withInput()
            ->withErrors($validator)
            ->with('data_failed_edit_document', [
                'guid' => $guid,
                'type' => 'folder', 
                'icon' => $icon
            ]);

        throw new ValidationException($validator, $response);
    }
}