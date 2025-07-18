<?php

namespace App\Http\Requests\Document;

use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class UploadFileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $allowedMimes = 'png,jpg,jpeg,svg,pdf,xlsx,csv,mp4';
        return [
            'file' => ['required', 'file', 'mimes:' . $allowedMimes],
            'guid' => 'nullable|string|exists:folders,id',
        ];
    }

    protected function failedValidation($validator)
    {
        $exception = new ValidationException($validator);
        session()->flash('data_failed_upload_file', $this->input());
        
        $exception->redirectTo = route('document-view-data');

        throw $exception;
    }
}