<?php

namespace App\Http\Requests\ProductFeature;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertProductFeatureRequest extends FormRequest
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
            'feature_name' => 'required',
            'level' => 'required',
            'parent_id' => 'required_if:level,2',
            'order_number' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'feature_name' => 'name'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        session()->flash('data_failed_feature', request()->input());
        session()->flash('section', 'feature');

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}

