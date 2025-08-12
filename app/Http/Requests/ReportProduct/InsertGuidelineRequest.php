<?php

namespace App\Http\Requests\ReportProduct;

use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Http\FormRequest;

class InsertGuidelineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Or add your authorization logic here
    }

    public function rules(): array
    {
        return [
            'product_guid' => 'required|uuid|exists:report_products,guid',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ];
    }

    protected function failedValidation($validator){
        $exception = new ValidationException($validator);
        session()->flash('data_failed_insert_guideline', $this->input());

        $exception->redirectTo = route('commercial-product-view-data');

        throw $exception;
    }
}