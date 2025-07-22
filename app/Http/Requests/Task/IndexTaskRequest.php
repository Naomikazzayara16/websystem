<?php

namespace App\Http\Requests\Task;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class IndexTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'guid' => 'required|uuid|exists:boards,guid',
        ];
    }

    public function attributes(): array
    {
        return [
            'guid' => 'board identifier',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        
        if ($this->ajax() || $this->wantsJson()) {
            throw $exception;
        }

        session()->flash('data_failed', request()->input());
        
        throw $exception;
    }
}
