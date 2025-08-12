<?php

namespace App\Http\Requests\ReportProduct;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditReportProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
            'guid' => 'required|uuid|exists:report_products,guid',
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:parameter_details,id',
            'code' => 'nullable|integer',
            'status_id' => 'required|integer|exists:parameter_details,id',
            'description' => 'nullable|string',
            'preview_url' => 'nullable|url|max:255',
            'top_price' => 'required|numeric|min:0',
            'bottom_price' => 'required|numeric|min:0',
            'version' => 'nullable|string|max:50',
            'pic_guid' => 'nullable|uuid|exists:users,guid',
            'publish_date' => 'nullable|date',
            'product_owner' => 'nullable|string|max:255',
            'demo_url' => 'nullable|url|max:255',
            'demo_username' => 'nullable|string|max:255',
            'demo_password' => 'nullable|string|max:255',
            'image_url' => 'nullable|url|max:255',
            'video_url' => 'nullable|url|max:255',
            'team_members' => 'nullable|array',
            'team_members.*' => 'uuid|exists:users,guid',
        ];
    }

    protected function failedValidation($validator){
        $exception = new ValidationException($validator);
        session()->flash('data_failed_edit_product', $this->input());
        $exception->redirectTo = route('commercial-product-view-data');

        throw $exception;

    }
}
