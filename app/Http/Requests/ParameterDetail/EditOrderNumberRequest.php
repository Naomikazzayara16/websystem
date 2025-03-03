<?php

namespace App\Http\Requests\ParameterDetail;

use Illuminate\Foundation\Http\FormRequest;

class EditOrderNumberRequest extends FormRequest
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
            'id' => 'required | exists:parameter_details,id',
            'order_number' => 'required'
        ];
    }
}
