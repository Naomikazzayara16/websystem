<?php

namespace App\Http\Requests\ProductTypeFeature;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InsertProductTypeFeatureRequest extends FormRequest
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
        $productGuid = $this->input('product_guid_type');

        return [
            'type_product' => [ 'required',
                                        Rule::unique('product_types', 'type_product_id')
                                            ->where(function ($query) use ($productGuid) {
                                                return $query->where('product_guid', $productGuid);
                                            })
                                            ->whereNull('deleted_at')->ignore($this->route('id')),
                                    ],
            'features' => [ 'required', 'array']
        ];
    }

    public function attributes(): array
    {
        return [
            'type_product' => 'type',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        session()->flash('data_failed_type', request()->input());
        session()->flash('section', 'type');

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}
