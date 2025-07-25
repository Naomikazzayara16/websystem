<?php

namespace App\Http\Requests\Leads;

use Illuminate\Foundation\Http\FormRequest;

class EditDetailLeadsRequest extends FormRequest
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
            'guid' => 'required',
            'leads_status' => 'nullable | exists:parameter_details,id',
            'leads_category' => 'nullable | exists:parameter_details,id',
            'office_guid' => 'nullable',
            'compamny_guid' => 'nullable',
            'client_guid' => 'nullable',
            'pic_guid' => 'nullable',
            'network_guid' => 'nullable',
        ];
    }
}
