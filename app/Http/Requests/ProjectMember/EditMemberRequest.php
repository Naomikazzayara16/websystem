<?php

namespace App\Http\Requests\ProjectMember;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditMemberRequest extends FormRequest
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
            'project_job_edit' => 'required | exists:parameter_details,id',
            'pic_member_edit' => 'required | exists:users,guid'
        ];
    }

    public function attributes(): array
    {
        return [
            'project_job_edit' => 'job',
            'pic_member_edit' => 'pic'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit_member', request()->input());
        session()->flash('section', 'member');

        $exception->redirectTo = url()->previous();

        throw $exception;
    }
}
