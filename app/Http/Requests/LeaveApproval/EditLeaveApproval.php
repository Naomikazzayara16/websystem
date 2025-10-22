<?php

namespace App\Http\Requests\LeaveApproval;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditLeaveApproval extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return[
            
            'status_edit' => 'required|exists:parameter_details,id',
            'reason_edit' => 'required_if:status_edit,' .config('constant.leave_request_rejected'),
        ];

    }

        public function attributes(): array
    {
        return [
            
            'status_edit'=>'status',
            'reason_edit' => 'reason'  
        ];

        
    }


    public function messages()
{
    return [
        'reason_edit.required_if' => 'The reason field is required.
',
    ];
}



    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = route('leave-approval-view-data');
            
        throw $exception;
        
    }
}