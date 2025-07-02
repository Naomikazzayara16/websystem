<?php

namespace App\Http\Requests\Leads;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditLeadsRequest extends FormRequest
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
            'leads_number_edit' => 'required',
            'leads_name_edit' => 'required',
            'company_guid_edit' => 'required | exists:companies,guid',
            'office_guid_edit' => 'required | exists:offices,guid',
            'client_guid_edit' => 'required | exists:clients,guid',
            'network_guid_edit' => 'required | exists:networks,guid',
            'pic_guid_edit' => 'required | exists:users,guid',
            'leads_category_edit' => 'required | exists:parameter_details,id',
            'leads_type_edit' => 'required | exists:parameter_details,id',
            'leads_status_edit' => 'required | exists:parameter_details,id',
            'leads_top_edit' => 'required | exists:parameter_details,id',
            'quotation_publish_edit' => 'required_with:sender_guid',
            'price_edit' => 'required',
            'client_email_edit' => 'nullable | email',
            'description_edit' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'leads_number_edit' => 'leads number',
            'leads_name_edit' => 'leads name',
            'company_guid_edit' => 'company',
            'office_guid_edit' => 'office',
            'client_guid_edit' => 'client',
            'network_guid_edit' => 'network',
            'pic_guid_edit' => 'pic',
            'leads_category_edit' => 'category',
            'leads_type_edit' => 'type',
            'leads_status_edit' => 'status',
            'leads_top_edit' => 'top',
            'quotation_publish_edit' => 'quotation publish',
            'price_edit' => 'price',
            'client_email_edit' => 'client email',
            'description_edit' => 'description'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = route('leads-view-data');

        throw $exception;
    }
}
