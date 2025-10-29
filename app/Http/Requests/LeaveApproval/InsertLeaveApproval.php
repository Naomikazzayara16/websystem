<?php

namespace App\Http\Requests\LeaveApproval;

use App\Models\EmployeeConfiguration;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertLeaveApproval extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules():array
    {
        return [
            'approved_by_guid' => 'nullable|string|max:36|exists:users,guid',
            'type_leave_id' => 'required|exists:parameter_details,id',
            'status_leave_id' => 'nullable|exists:parameter_details,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'description' => 'nullable',
            'reason' => 'nullable',

        ];
    }

    public function attributes(): array
    {
        return [
            'user_request_guid' => 'request by',
            'approved_by_guid' => 'approved by',
            'type_leave_id' => 'type',
            'status_leave_id' => 'status',
            'start_date' => 'start date',
            'end_date' => 'end date'
        ];
    }

        protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        //dd($exception);
        // Simpan input lama secara manual
        session()->flash('data_failed', request()->input());

        $exception->redirectTo = route('leave-approval-view-data');

        
        throw $exception;
        
    }

 public function withValidator(Validator $validator)
{
    $validator->after(function ($validator) {
        $userGuid = $this->input('user_request_guid');
        $currentYear = now()->year;

        $publicHolidays = config('constant.public_holidays'); 

        $leaves = \App\Models\LeaveRequest::where('user_request_guid', $userGuid)
            ->whereYear('start_date', $currentYear)
            ->whereNotIn('status_leave_id', [
                config('constant.leave_request_draft'),
                config('constant.leave_request_rejected')
            ])
            ->get();

        $totalDaysTaken = 0;
        foreach ($leaves as $leave) {
            if ($leave->start_date && $leave->end_date) {
                $start = \Carbon\Carbon::parse($leave->start_date);
                $end   = \Carbon\Carbon::parse($leave->end_date);

                while ($start->lte($end)) {
                    $formattedDate = $start->format('Y-m-d');
                    if ($start->isWeekday() && !in_array($formattedDate, $publicHolidays)) {
                        $totalDaysTaken++;
                    }
                    $start->addDay();
                }
            }
        }

        // Hitung cuti baru
        $startNew = \Carbon\Carbon::parse($this->input('start_date'));
        $endNew   = \Carbon\Carbon::parse($this->input('end_date'));
        $newLeaveDays = 0;
        while ($startNew->lte($endNew)) {
            $formattedDate = $startNew->format('Y-m-d');
            if ($startNew->isWeekday() && !in_array($formattedDate, $publicHolidays)) {
                $newLeaveDays++;
            }
            $startNew->addDay();
        }

    $maxLeaveDays = EmployeeConfiguration::where('guid', config('constant.leave_max_guid'))
        ->value('value1');
 

        if (($totalDaysTaken + $newLeaveDays) >= $maxLeaveDays) {
            // Tambahin error aja ke validator
            $validator->errors()->add('end_date', 'You have exceeded the maximum leave days for this year.');
        }
    });
}


}