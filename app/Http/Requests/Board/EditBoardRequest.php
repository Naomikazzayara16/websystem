<?php

namespace App\Http\Requests\Board;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditBoardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'project_guid' => 'required|exists:projects,guid',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'board name',
            'project_guid' => 'project',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        
        session()->flash('board_validation_failed', request()->input());
        
        throw $exception;
    }
}
