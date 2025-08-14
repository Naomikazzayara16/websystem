<?php

namespace App\Http\Requests\Product;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EditProductRequest extends FormRequest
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
            'product_name_edit' => ['required', 'string', 'max:255'],
            'code_edit' => [
                            'required', 
                            'string', 
                            'max:50', 
                            Rule::unique('products', 'code')->ignore($this->input('guid'), 'guid')
                        ],
            'product_category_edit' => ['required', 'exists:parameter_details,id'],
            'url_image_edit' => ['nullable', 'image', 'mimes:jpeg,png,svg,jpg', 'max:2048'],
        ];
    }

    /**
     * Custom attribute names for better error messages.
     */
    public function attributes(): array
    {
        return [
            'product_name_edit' => 'name',
            'code_edit' => 'code',
            'product_category_edit' => 'category',
            'url_image_edit' => 'url image',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = route('product-view-data');

        throw $exception;
    }
}
