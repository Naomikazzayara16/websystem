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
            'category_id' => 'required|exists:parameter_details,id',
            'code' => 'required|string|max:255',
            'status_id' => 'required|exists:parameter_details,id',
            'description' => 'nullable|string',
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
            'deck_file' => 'nullable|file|mimes:pdf',
        ];
    }

    protected function failedValidation($validator)
    {        

        $exception = new ValidationException($validator);
        session()->flash('data_failed_edit_product', $this->input());
        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}
