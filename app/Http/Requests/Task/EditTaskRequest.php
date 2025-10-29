<?php

namespace App\Http\Requests\Task;

use App\Models\ParameterDetail;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $taskTypeIds = ParameterDetail::where('parameter_master_id', config('constant.task_type_master'))
            ->pluck('id')
            ->toArray();
        
        $taskLevelIds = ParameterDetail::where('parameter_master_id', config('constant.task_level_master'))
            ->pluck('id')
            ->toArray();
        
        $taskCategoryIds = ParameterDetail::where('parameter_master_id', config('constant.task_category_master'))
            ->pluck('id')
            ->toArray();
        
        $taskPriorityIds = ParameterDetail::where('parameter_master_id', config('constant.task_priority_master'))
            ->pluck('id')
            ->toArray();
        
        $taskStatusIds = ParameterDetail::where('parameter_master_id', config('constant.task_status_master'))
            ->pluck('id')
            ->toArray();

        return [
            'type_id_edit' => 'required|integer|in:' . implode(',', $taskTypeIds),
            'level_id_edit' => 'required|integer|in:' . implode(',', $taskLevelIds),
            'feature_edit' => 'required|string',
            'task_edit' => 'required|string',
            'category_id_edit' => 'required|in:' . implode(',', $taskCategoryIds),
            'start_date_edit' => 'required|date',
            'due_date_edit' => 'required|date|after_or_equal:start_date',
            'assignee_guid_edit' => 'required|uuid|exists:users,guid',
            'priority_id_edit' => 'required|integer|in:' . implode(',', $taskPriorityIds),
            'percentage_progress_edit' => 'nullable|integer|min:0|max:100',
            'status_id_edit' => 'required|integer|in:' . implode(',', $taskStatusIds),
            'requester_edit' => 'required|string',
            'request_date_edit' => 'nullable|date'
        ];
    }

    public function attributes(): array
    {
        return [
            'type_id_edit' => 'type',
            'level_id_edit' => 'level',
            'feature_edit' => 'feature',
            'task_edit' => 'task description',
            'category_id_edit' => 'category',
            'start_date_edit' => 'start date',
            'due_date_edit' => 'due date',
            'assignee_guid_edit' => 'assignee',
            'priority_id_edit' => 'priority',
            'percentage_progress_edit' => 'progress percentage',
            'status_id_edit' => 'status',
            'requester_edit' => 'requester',
            'request_date_edit' => 'request date',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        
        session()->flash('data_failed_edit', request()->input());
        $exception->redirectTo = url()->previous();
        
        throw $exception;
    }
}
