<?php

namespace App\Http\Requests\ProductCommercial;

use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Http\FormRequest;

class InsertProductCommercialRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'category_product_id' => 'required|exists:parameter_details,id',
            'code' => 'required|string|max:255',
            'status_product_id' => 'required|exists:parameter_details,id',
            'description' => 'nullable|string',
            'deck_file' => 'required|file|mimes:pdf|max:10240',
            'top_price' => 'required',
            'bottom_price' => 'required',
            'version' => 'nullable|string|max:50',
            'pic_guid' => 'required|uuid|exists:users,guid',
            'publish_date' => 'nullable|date',
            'product_owner_guid' => 'required|uuid|exists:users,guid',
            'url_demo' => 'nullable|url|max:255',
            'username_demo' => 'nullable|string|max:255',
            'password_demo' => 'nullable|string|max:255',
            'url_image' => 'nullable|url|max:255',
            'url_video' => 'nullable|url|max:255',
            'team_members' => 'nullable|array',
            'team_members.*' => 'uuid|exists:users,guid',
        ];
    }

    public function attributes()
    {
        return [
            'category_product_id' => 'Category',
            'status_product_id' => 'Status',
            'url_demo' => 'Demo URL',
            'username_demo' => 'Demo Username',
            'password_demo' => 'Demo Password',
            'url_image' => 'Image URL',
            'url_video' => 'Video URL',
            'team_members' => 'Team Members',
            'deck_file' => 'Deck File',
            'product_owner_guid' => 'Product Owner',
            'pic_guid' => 'PIC',
        ];
    }

    protected function failedValidation($validator)
    {
        session()->flash('data_failed_insert_product', $this->input());

        $exception = new ValidationException($validator);
        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}