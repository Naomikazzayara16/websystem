<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Validation\Validator;
class InsertFolderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * In a real application, you might check if the authenticated user
     * has permission to create a folder. For now, we'll allow it.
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
            'icon' => 'nullable|string|',
            'parent_id' => 'nullable|uuid|exists:folders,id',
            'created_by' => 'nullable|uuid|exists:users,id',
        ];

    }

    protected function failedValidation($validator)
    {
        $exception = new ValidationException($validator);
        session()->flash('data_failed_create_folder', $this->input());
        
        $exception->redirectTo = route('document-view-data');

        throw $exception;
    }
}