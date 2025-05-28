<?php

namespace App\Http\Requests\ProductTag;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditProductTagRequest extends FormRequest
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
            'product_tag_name_edit' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'product_tag_name_edit' => 'product tag name'
        ];
    }


    protected function failedValidation(Validator $validator)
    {
        $execption = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit', request()->input());

        $execption->redirectTo = route('masterdata.product-tag.view');

        throw $execption;
    }
}
