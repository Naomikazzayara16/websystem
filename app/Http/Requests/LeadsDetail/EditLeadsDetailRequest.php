<?php

namespace App\Http\Requests\LeadsDetail;

use Illuminate\Foundation\Http\FormRequest;

class EditLeadsDetailRequest extends FormRequest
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
            'leads_guid_edit' => 'required | exists:leads,guid',
            'type_leads_detail_id_edit' => 'required | exists:parameter_details,id',
            'notes_edit' => 'required'
        ];
    }
}
