<?php

namespace App\Http\Requests\ProductCommercial;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditProductCommercialGuidelineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'guid' => 'required|uuid|exists:product_commercial_guidelines,guid',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ];
    }

    public function attributes()
    {
        return [
            'guid' => 'Guideline',
        ];
    }

    protected function failedValidation($validator)
    {
        $exception = new ValidationException($validator);

        session()->flash('data_failed_edit_guideline', $this->input());

        $exception->redirectTo = redirect()->back();

        throw $exception;
    }
}