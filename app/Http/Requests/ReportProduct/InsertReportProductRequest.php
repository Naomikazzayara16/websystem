<?php

namespace App\Http\Requests\ReportProduct;

use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Http\FormRequest;

class InsertReportProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Or add your authorization logic here
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:parameter_details,id',
            'code' => 'nullable|integer',
            'status_id' => 'required|integer|exists:parameter_details,id',
            'description' => 'nullable|string',
            'deck_file' => 'nullable|file|mimes:pdf|max:10240',
            'top_price' => 'required|numeric|min:0',
            'bottom_price' => 'required|numeric|min:0',
            'version' => 'nullable|string|max:50',
            'pic_guid' => 'nullable|uuid|exists:users,guid',
            'publish_date' => 'nullable|date',
            'product_owner' => 'nullable|string|max:255',
            'link_url' => 'nullable|url|max:255',
            'link_password' => 'nullable|string|max:255',
            'media_url' => 'nullable|url|max:255',
            'team_member_guid' => 'nullable|uuid|exists:users,guid',
        ];
    }

    protected function failedValidation($validator){
        $exception = new ValidationException($validator);
        session()->flash('data_failed_insert_product', $this->input());

        $exception->redirectTo = route('commercial-product-view-data');

        throw $exception;
    }
}