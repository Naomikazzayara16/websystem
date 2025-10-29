<?php

namespace App\Http\Requests\LeadsMember;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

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
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pic_member_edit' => [
                                'required',
                                'exists:users,guid',
                                Rule::unique('leads_relation_members', 'pic_guid')
                                    ->where(fn ($query) => $query->where('leads_guid', $this->leads_guid_member_edit)),
                            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'pic_member_edit' => 'member'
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
