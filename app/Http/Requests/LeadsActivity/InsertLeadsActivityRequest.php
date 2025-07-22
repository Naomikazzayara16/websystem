<?php

namespace App\Http\Requests\LeadsActivity;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertLeadsActivityRequest extends FormRequest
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
            'leads_guid_activity' => 'required | exists:leads,guid',
            'title' => 'required',
            'start_date_activity' => 'required',
            'end_date_activity' => 'required',
            'pic_activity' => 'required | exists:users,guid',
            'job_activity' => 'required | exists:parameter_details,id',
            'status_activity' => 'required | exists:parameter_details,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'leads_guid_activity' => 'leads guid',
            'status_activity' => 'status',
            'job_activity' => 'job',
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

        $exception->redirectTo = route('leads-view-page', ['guid' => request()->input('leads_guid_activity')]);

        throw $exception;
    }
}
