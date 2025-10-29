<?php

namespace App\Http\Requests\ProductTypeFeature;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EditProductTypeFeatureRequest extends FormRequest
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
        $productGuid = $this->input('product_guid_type_edit');

        return [
            'type_product_edit' => [ 'required',
                                        Rule::unique('product_types', 'type_product_id')
                                            ->ignore($this->input('type_id'))
                                            ->where(function ($query) use ($productGuid) {
                                                return $query->where('product_guid', $productGuid);
                                            })->whereNull('deleted_at'),
                                    ],
            'features_edit' => [ 'required', 'array']
        ];
    }

    public function attributes(): array
    {
        return [
            'type_product_edit' => 'type',
            'features_edit' => 'features'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        session()->flash('data_failed_edit_type', request()->input());
        session()->flash('section', 'type');

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}
