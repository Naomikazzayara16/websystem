<?php

namespace App\Http\Requests\LeadsDocument;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditLeadsDocumentRequest extends FormRequest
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
            'title_document_edit' => 'required',
            'url_document_edit' => 'required',
            'type_document_edit' => 'required',
            'send_date_edit' => 'nullable | required_with:sender_guid_edit',
        ];
    }

    public function attributes(): array
    {
        return [
            'title_document_edit' => 'title',
            'url_document_edit' => 'url document',
            'type_document_edit' => 'type',
            'sender_guid_edit' => 'sender',
            'send_date_edit' => 'send date'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit_document', request()->input());
        session()->flash('section', 'document');

        $exception->redirectTo = route('leads-view-page', ['guid' => request()->input('leads_guid_document_edit')]);

        throw $exception;
    }
}
