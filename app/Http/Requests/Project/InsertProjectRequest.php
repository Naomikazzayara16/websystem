<?php

namespace App\Http\Requests\Project;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertProjectRequest extends FormRequest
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
            'project_number' => 'required | unique:projects,project_number',
            'project_name' => 'required',
            'start_date' => 'required',
            'due_date' => 'nullable | after_or_equal:start_date',
            'company_guid' => 'required | exists:companies,guid',
            'office_guid' => 'required | exists:offices,guid',
            'client_guid' => 'required | exists:clients,guid',
            'commercial_guid' => 'required | exists:users,guid',
            'pm_guid' => 'required | exists:users,guid',
            'pic_guid' => 'required | exists:users,guid',
            'project_category' => 'required | exists:parameter_details,id',
            'project_type' => 'required | exists:parameter_details,id',
            'project_status' => 'required | exists:parameter_details,id',
            'project_top' => 'required | exists:parameter_details,id',
            'url_image' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048'
        ];
    }

    public function attributes(): array
    {
        return [
            'company_guid' => 'company',
            'office_guid' => 'office',
            'client_guid' => 'client',
            'commercial_guid' => 'commercial',
            'pm_guid' => 'project manager',
            'pic_guid' => 'pic',
            'project_category' => 'category',
            'project_type' => 'type',
            'project_status' => 'status',
            'project_top' => 'top',
            'url_image' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed', request()->input());

        $exception->redirectTo = route('project-view-data');

        throw $exception;
    }
}
