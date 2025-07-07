<?php

namespace App\Http\Requests\ProjectActivity;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertProjectActivityRequest extends FormRequest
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
            'project_guid_activity' => 'required | exists:projects,guid',
            'title' => 'required',
            'start_date_activity' => 'required',
            'end_date_activity' => 'required',
            'pic_activity' => 'required | exists:users,guid',
            'type_activity' => 'required | exists:parameter_details,id',
            'url_document_activity' => 'nullable|file|mimes:doc,docx,xlsx,pdf'
        ];
    }

    public function attributes(): array
    {
        return [
            'project_guid_activity' => 'project guid',
            'type_activity' => 'type',
            'pic_activity' => 'pic',
            'start_date_activity' => 'start date',
            'end_date_activity' => 'end date',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_activity', request()->input());

        $exception->redirectTo = route('project-view-page', ['guid' => request()->input('project_guid_activity')]);

        throw $exception;
    }
}
