<?php

namespace App\Http\Requests\Task;

use App\Models\ParameterDetail;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertTaskRequest extends FormRequest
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
            'board_guid' => 'required|uuid|exists:boards,guid',
            'parent_task_guid' => 'nullable|uuid|exists:tasks,guid',
            'type_id' => 'required|integer|in:' . implode(',', $taskTypeIds),
            'level_id' => 'required|integer|in:' . implode(',', $taskLevelIds),
            'feature' => 'required|string',
            'task' => 'required|string',
            'category_id' => 'required|in:' . implode(',', $taskCategoryIds),
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'assignee_guid' => 'required|uuid|exists:users,guid',
            'priority_id' => 'required|integer|in:' . implode(',', $taskPriorityIds),
            'percentage_progress' => 'nullable|integer|min:0|max:100',
            'status_id' => 'required|integer|in:' . implode(',', $taskStatusIds),
            'requester' => 'required|string',
            'request_date' => 'nullable|date'
        ];
    }

    public function attributes(): array
    {
        return [
            'board_guid' => 'board',
            'parent_task_guid' => 'parent task',
            'type_id' => 'type',
            'level_id' => 'level',
            'feature' => 'feature',
            'task' => 'task description',
            'category_id' => 'category',
            'start_date' => 'start date',
            'due_date' => 'due date',
            'assignee_guid' => 'assignee',
            'priority_id' => 'priority',
            'percentage_progress' => 'progress percentage',
            'status_id' => 'status',
            'requester' => 'requester',
            'request_date' => 'request date',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        
        if ($this->ajax() || $this->wantsJson()) {
            throw $exception;
        }

        session()->flash('data_failed', request()->input());
        
        $boardGuid = $this->input('board_guid');
        if ($boardGuid) {
            $exception->redirectTo = route('task-view-data', ['guid' => $boardGuid]);
        }
        
        throw $exception;
    }
}
