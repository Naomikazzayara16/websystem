<?php

namespace App\Http\Requests\LeadsDetail;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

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
            'notes_edit' => 'required',
            'url_document_edit' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];
    }

    public function attributes(): array
    {
        return [
            'leads_guid_edit' => 'leads',
            'type_leads_detail_id_edit' => 'type',
             'url_document_edit' => 'url document'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}
