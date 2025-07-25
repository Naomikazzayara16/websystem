<?php

namespace App\Http\Requests\LeadsNotes;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditLeadsNotesRequest extends FormRequest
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
            'status_notes_edit' => 'required',
            'notes_edit' => 'required'
        ];
    }

    public function attributes(): array
    {
        return [
            'status_notes_edit' => 'status',
            'notes_edit' => 'notes'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit_notes', request()->input());
        session()->flash('section', 'notes');
        
        $exception->redirectTo = route('leads-view-page', ['guid' => request()->input('leads_guid_notes_edit')]);

        throw $exception;
    }
}
