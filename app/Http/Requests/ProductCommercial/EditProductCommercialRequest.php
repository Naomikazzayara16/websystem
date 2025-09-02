<?php

namespace App\Http\Requests\ProductCommercial;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditProductCommercialRequest extends FormRequest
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
        $rules =  [            
            'guid' => 'required|uuid|exists:product_commercials,guid',
            'name' => 'required|string|max:255',
            'category_product_id' => 'required|exists:parameter_details,id',
            'code' => 'required|string|max:255',
            'status_product_id' => 'required|exists:parameter_details,id',
            'description' => 'nullable|string',
            'top_price'    => 'required|numeric|min:0|gte:bottom_price_edit',
            'bottom_price' => 'required|numeric|min:0|lte:top_price_edit',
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
            'deck_file' => 'nullable|file|mimes:pdf|max:10240',
        ];

        // Add _edit suffix to all the rules
        $suffixedRules = [];
        foreach ($rules as $key => $value) {
            if (str_contains($key, '.*')) {
                 $newKey = str_replace('.*', '_edit.*', $key);
                 $suffixedRules[$newKey] = $value;
            } else {
                 $suffixedRules[$key . '_edit'] = $value;
            }
        }
        return $suffixedRules;
    }

    public function attributes()
    {
        return [           
            'name_edit'  => 'name',
            'category_product_id_edit' => 'category',
            'status_product_id_edit' => 'status',
            'url_demo_edit' => 'demo url',
            'username_demo_edit' => 'demo username',
            'password_demo_edit' => 'demo password',
            'url_image_edit' => 'Image url',
            'url_video_edit' => 'Video url',
            'team_members_edit' => 'team members',
            'deck_file_edit' => 'deck file',
            'product_owner_guid_edit' => 'product owner',
            'pic_guid_edit  ' => 'pic',
            'top_price_edit' => 'top price',
            'bottom_price_edit' => 'bottom price'
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'top_price_edit' => $this->normalizePrice($this->top_price_edit),
            'bottom_price_edit' => $this->normalizePrice($this->bottom_price_edit),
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

    protected function passedValidation()
    {
        $this->merge([
            'top_price_edit' => $this->formatPrice($this->top_price_edit),
            'bottom_price_edit' => $this->formatPrice($this->bottom_price_edit),
        ]);
    }

    protected function failedValidation($validator)
    {
        $exception = new ValidationException($validator);

        $data['top_price_edit'] = $this->formatPrice($this->top_price_edit);
        $data['bottom_price_edit'] = $this->formatPrice($this->bottom_price_edit);

        session()->flash('data_failed_edit_product', $data);
        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}