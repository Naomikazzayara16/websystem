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
            'top_price'    => 'required|numeric|min:0|gte:bottom_price',
            'bottom_price' => 'required|numeric|min:0|lte:top_price',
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

    protected function prepareForValidation()
    {
        $this->merge([
            'top_price' => $this->normalizePrice($this->top_price),
            'bottom_price' => $this->normalizePrice($this->bottom_price),
        ]);
    }

    private function normalizePrice($value)
    {
        if (!$value) {
            return null;
        }

        $value = str_replace('.', '', $value);
        $value = str_replace(',', '.', $value);

        return is_numeric($value) ? $value : null;
    }

    private function formatPrice($value)
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $number = floatval($value);

        return number_format($number, 2, ',', '.');
    }

    public function attributes()
    {
        return [        
            'category_product_id' => 'category',
            'status_product_id' => 'status',
            'url_demo' => 'demo url',
            'username_demo' => 'Demo Username',
            'password_demo' => 'Demo Password',
            'url_image' => 'image url',
            'url_video' => 'video url',
            'team_members' => 'team members',
            'deck_file' => 'deck file',
            'product_owner_guid' => 'product owner',
            'pic_guid' => 'pic',
        ];
    }

    public function messages()
    {
        return [
            'bottom_price.lte' => 'The :attribute must be less than or equal to top price.',
            'top_price.gte'    => 'The :attribute must be greater than or equal to bottom price.',
        ];
    }
    
    protected function passedValidation()
    {
        $this->merge([
            'top_price' => $this->formatPrice($this->top_price),
            'bottom_price' => $this->formatPrice($this->bottom_price),
        ]);
    }

    protected function failedValidation($validator)
    {
        //Reformat price
        $data = $this->input();
        $data['top_price'] = $this->formatPrice($this->top_price);
        $data['bottom_price'] = $this->formatPrice($this->bottom_price);

        session()->flash('data_failed_insert_product', $data);

        $exception = new ValidationException($validator);
        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}