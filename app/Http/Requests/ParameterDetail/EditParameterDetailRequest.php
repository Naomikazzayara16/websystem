<?php

namespace App\Http\Requests\ParameterDetail;

use Illuminate\Foundation\Http\FormRequest;

class EditParameterDetailRequest extends FormRequest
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
            'parameter_master_id_edit' => 'required',
            'order_number_edit' => 'required',
            'value1_edit' => 'required | string',
            'value2_edit' => 'string',
            'value3_edit' => 'string',
            'icon_edit' => 'string',
        ];
    }
}
