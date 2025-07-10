<?php

namespace App\Http\Requests\Task;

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
        return [
            'board_guid' => 'required|uuid|exists:boards,guid',
            'parent_task_guid' => 'nullable|uuid|exists:tasks,guid',
            'type' => 'required|in:In Scope,Revision,New Features',
            'level' => 'required|in:Minor,Moderate,Major',
            'features' => 'required|string',
            'task' => 'required|string',
            'category' => 'required|string',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'assignee_guid' => 'required|uuid|exists:users,guid',
            'priority' => 'required|in:low,medium,high',
            'percentage_progress' => 'nullable|integer|min:0|max:100',
            'status' => 'required|in:In progress,Review,Done',
            'requester_guid' => 'required|uuid|exists:users,guid',
            'request_date' => 'nullable|date'
        ];
    }

    public function attributes(): array
    {
        return [
            'board_guid' => 'board',
            'parent_task_guid' => 'parent task',
            'type' => 'task type',
            'level' => 'task level',
            'features' => 'features',
            'task' => 'task description',
            'category' => 'category',
            'start_date' => 'start date',
            'due_date' => 'due date',
            'assignee_guid' => 'assignee',
            'priority' => 'priority',
            'percentage_progress' => 'progress percentage',
            'status' => 'status',
            'requester_guid' => 'requester',
            'request_date' => 'request date',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        
        if ($this->ajax() || $this->wantsJson()) {
            throw $exception;
        }

        session()->flash('task_validation_failed', request()->input());
        
        $boardGuid = $this->input('board_guid');
        if ($boardGuid) {
            $exception->redirectTo = route('task-index', ['id' => $boardGuid]);
        }
        
        throw $exception;
    }
}
