<?php

namespace App\Http\Requests\ProductFeature;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditProductFeatureRequest extends FormRequest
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
            'feature_name_edit' => 'required',
            'level_edit' => 'required',
            'parent_id_edit' => 'required_if:level_edit,2',
            'order_number_edit' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'feature_name_edit' => 'name',
            'level_edit' => 'level',
            'parent_id_edit' => 'parent',
            'order_number_edit' => 'order number'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        session()->flash('data_failed_edit_feature', request()->input());
        session()->flash('section', 'feature');

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}
