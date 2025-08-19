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
            'name' => 'required|string',
            'category_id' => 'required|exists:parameter_details,id',
            'code' => 'required|string',
            'status_id' => 'required|exists:parameter_details,id',
            'description' => 'nullable|string',
            'deck_file' => 'required|file|mimes:pdf',
            'top_price' => 'required',
            'bottom_price' => 'required',
            'version' => 'nullable|string|max:50',
            'pic_guid' => 'required|uuid|exists:users,guid',
            'publish_date' => 'nullable|date',
            'product_owner_guid' => 'required|uuid|exists:users,guid',
            'demo_url' => 'nullable|url|max:255',
            'demo_username' => 'nullable|string|max:255',
            'demo_password' => 'nullable|string|max:255',
            'image_url' => 'nullable|url|max:255',
            'video_url' => 'nullable|url|max:255',
            'team_members' => 'nullable|array',
            'team_members.*' => 'uuid|exists:users,guid',
        ];
    }

    protected function failedValidation($validator)
    {
        
        $sessionKey = $this->isMethod('put') ? 'data_failed_edit_product' : 'data_failed_insert_product';
        session()->flash($sessionKey, $this->input());

        $exception = new ValidationException($validator);
        $exception->redirectTo = route('commercial-product-view-data');

        throw $exception;
    }
}