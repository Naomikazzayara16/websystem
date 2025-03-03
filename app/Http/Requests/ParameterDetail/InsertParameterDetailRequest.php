<?php

namespace App\Http\Requests\ParameterDetail;

use Illuminate\Foundation\Http\FormRequest;

class InsertParameterDetailRequest extends FormRequest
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
            'parameter_master_id' => 'required',
            'order_number' => 'required',
            'value1' => 'required | string',
            'value2' => 'nullable | string',
            'value3' => 'nullable | string',
            'icon' => 'nullable | string',
        ];
    }
}
