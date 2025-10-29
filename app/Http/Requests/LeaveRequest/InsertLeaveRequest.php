<?php

namespace App\Http\Requests\LeaveRequest;

use App\Models\EmployeeConfiguration;
use App\Models\PublicHoliday;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertLeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'approved_by_guid' => 'nullable|string|max:36|exists:users,guid',
            'type_leave_id' => 'required|exists:parameter_details,id',
            'status_leave_id' => 'nullable|exists:parameter_details,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'description' => 'required|string',
            'reason' => 'nullable',
            'date_requested' => 'nullable|date'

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
        // Simpan input lama (kalau masih mau)
        // session()->flash('data_failed', request()->except(['start_date', 'end_date']));
        session()->flash('data_failed', request()->input());

        // Paksa redirect tanpa query string
        $exception->redirectTo = route('leave-request-view-data');

        throw $exception;
    }


    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $user = Auth::user();
            $userGuid = $user->guid;
            $currentYear = now()->year;

            $publicHolidays = \App\Models\PublicHoliday::pluck('date')->toArray();

            // Ambil semua cuti user di tahun berjalan
            $leaves = \App\Models\LeaveRequest::where('user_request_guid', $userGuid)
                ->whereYear('start_date', $currentYear)
                ->whereHas('status_leave', function ($query) {
                    $query->where('value1', 'not like', '%Draft%')
                          ->where('value1', 'not like', '%Rejected%');
                })
                ->get();

            // Hitung total cuti yang sudah diambil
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

            // Hitung cuti baru yang diajukan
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

            $maxLeaveDays = \App\Models\ParameterDetail::where('value1', 'like', '%Maximum Leave Days%')
                ->value('value1');

            //dd($maxLeaveDays);
            // Kalau total cuti melebihi batas
            if (($totalDaysTaken + $newLeaveDays) > $maxLeaveDays) {
                $validator->errors()->add('end_date', 'You have exceeded the maximum leave days for this year.');
                // Lempar ke failedValidation biar konsisten
                $this->failedValidation($validator);
            }
        });
    }
}
