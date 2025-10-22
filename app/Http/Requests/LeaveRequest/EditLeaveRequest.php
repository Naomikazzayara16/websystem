<?php

namespace App\Http\Requests\LeaveRequest;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditLeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules():array
    {
        return[
            'type_edit' => 'required|exists:parameter_details,id',
            // 'status_edit' => 'required|exists:parameter_details,id',
            'start_date_edit' => 'required|date',
            'end_date_edit' => 'required|date',
            'description_edit' => 'required',
            'reason_edit' => 'nullable',
            //'reason_edit' => 'required_if:status_edit,leave_request_rejected',
        ];



    }

        public function attributes(): array
    {
        return [
            'type_edit' => 'type',
            'status_edit'=>'status',
            'start_date_edit' => 'date start',
            'end_date_edit' => 'date end',
            'description_edit' => 'description',
            'reason_edit' => 'reason'  
        ];

        
    }

            protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        // dd($exception);
        // Simpan input lama secara manual
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = route('leave-request-view-data');

        


        throw $exception;
        
    }
}