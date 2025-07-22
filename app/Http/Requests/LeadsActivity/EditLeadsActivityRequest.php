<?php

namespace App\Http\Requests\LeadsActivity;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditLeadsActivityRequest extends FormRequest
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
            'leads_guid_activity_edit' => 'required | exists:leads,guid',
            'title_edit' => 'required',
            'start_date_activity_edit' => 'required',
            'end_date_activity_edit' => 'required',
            'pic_activity_edit' => 'required | exists:users,guid',
            'job_activity_edit' => 'required | exists:parameter_details,id',
            'status_activity_edit' => 'required | exists:parameter_details,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'leads_guid_activity_edit' => 'leads guid',
            'status_activity_edit' => 'status',
            'job_activity_edit' => 'job',
            'pic_activity_edit' => 'pic',
            'start_date_activity_edit' => 'start date',
            'end_date_activity_edit' => 'end date',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit_activity', request()->input());

        $exception->redirectTo = route('leads-view-page', ['guid' => request()->input('leads_guid_activity_edit')]);

        throw $exception;
    }
}
