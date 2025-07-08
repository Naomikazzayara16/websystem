<?php

namespace App\Http\Requests\ProjectActivity;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
class EditProjectActivityRequest extends FormRequest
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
            'title_edit' => 'required',
            'start_date_activity_edit' => 'required',
            'end_date_activity_edit' => 'required',
            'pic_activity_edit' => 'required | exists:users,guid',
            'type_activity_edit' => 'required | exists:parameter_details,id',
            'url_document_activity_edit' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];
    }

    public function attributes(): array
    {
        return [
            'type_activity_edit' => 'type',
            'pic_activity_edit' => 'pic',
            'start_date_activity_edit' => 'start date',
            'end_date_activity_edit' => 'end date',
            'title_edit' => 'title',
            'url_document_activity_edit' => 'document'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit_activity', request()->input());

        $exception->redirectTo = route('project-view-page', ['guid' => request()->input('project_guid_activity_edit')]);

        throw $exception;
    }
}
