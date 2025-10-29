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
            'guid_edit' => 'required|uuid|exists:product_commercial_guidelines,guid',
            'title_edit' => 'required|string|max:255',
            'content_edit' => 'required|string',
        ];
    }

    public function attributes()
    {
        return [
            'guid_edit' => 'guideline',
            'title_edit' => 'title',
            'content_edit' => 'content'
        ];
    }

    protected function failedValidation($validator)
    {
        $exception = new ValidationException($validator);

        $input = $this->input();

        if (isset($input['content_edit'])) {
            $input['content_edit'] = base64_encode($input['content_edit']);
        }

        session()->flash('data_failed_edit_guideline', $input);

        session()->flash('section', 'guidelines');

        throw $exception;
    }
}