<?php

namespace App\Http\Requests\Leads;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertLeadsRequest extends FormRequest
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
            'leads_number' => 'required | unique:leads,leads_number',
            'leads_name' => 'required',
            'company_guid' => 'required | exists:companies,guid',
            'office_guid' => 'required | exists:offices,guid',
            'client_guid' => 'required | exists:clients,guid',
            'network_guid' => 'required | exists:networks,guid',
            'pic_guid' => 'required | exists:users,guid',
            'leads_category' => 'required | exists:parameter_details,id',
            'leads_type' => 'required | exists:parameter_details,id',
            'leads_status' => 'required | exists:parameter_details,id',
            'leads_top' => 'required | exists:parameter_details,id',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed', request()->input());

        $exception->redirectTo = route('leads-list.view.data');

        throw $exception;
    }
}
