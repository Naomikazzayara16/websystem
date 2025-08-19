<?php

namespace App\Http\Requests\ReportProduct;

use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Http\FormRequest;

class EditGuidelineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Or add your authorization logic here
    }

    public function rules(): array
    {
        return [        
            'guideline_guid' => 'required|exists:guidelines,guid',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ];
    }

    protected function failedValidation($validator){
        $exception = new ValidationException($validator);    
        
        session()->flash('data_failed_edit_guideline', $this->input());

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}