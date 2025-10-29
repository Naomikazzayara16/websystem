<?php

namespace App\Http\Requests\ProductCommercial;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertProductCommercialGuidelineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_commercial_guid' => 'required|uuid|exists:product_commercials,guid',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ];
    }

    public function attributes()
    {
        return [
            'product_commercial_guid' => 'Product',
        ];
    }

    protected function failedValidation($validator)
    {
        $exception = new ValidationException($validator);

        $input = $this->input();

        if (isset($input['content'])) {
            $input['content'] = base64_encode($input['content']);
        }

        session()->flash('data_failed_insert_guideline', $input);

        session()->flash('section', 'guidelines');

        throw $exception;
    }
}