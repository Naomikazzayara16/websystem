<?php

namespace App\Http\Requests\Project;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EditProjectRequest extends FormRequest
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
            'project_number_edit' => [
                            'required', 
                            'string', 
                            'max:50', 
                            Rule::unique('projects', 'project_number')->ignore($this->input('guid'), 'guid')
                        ],
            'project_name_edit' => 'required',
            'start_date_edit' => 'required',
            'company_guid_edit' => 'required | exists:companies,guid',
            'office_guid_edit' => 'required | exists:offices,guid',
            'client_guid_edit' => 'required | exists:clients,guid',
            'commercial_guid_edit' => 'required | exists:users,guid',
            'pm_guid_edit' => 'required | exists:users,guid',
            'pic_guid_edit' => 'required | exists:users,guid',
            'project_category_edit' => 'required | exists:parameter_details,id',
            'project_type_edit' => 'required | exists:parameter_details,id',
            'project_status_edit' => 'required | exists:parameter_details,id',
            'project_top_edit' => 'required | exists:parameter_details,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'project_number_edit' => 'project number',
            'project_name_edit' => 'name',
            'start_date_edit' => 'start date',
            'due_date_edit' => 'due date',
            'company_guid_edit' => 'company',
            'office_guid_edit' => 'office',
            'client_guid_edit' => 'client',
            'commercial_guid_edit' => 'commercial',
            'pm_guid_edit' => 'project manager',
            'pic_guid_edit' => 'pic',
            'project_category_edit' => 'category',
            'project_type_edit' => 'type',
            'project_status_edit' => 'status',
            'project_top_edit' => 'top',
            'url_image_edit' => 'nullable|image|mimes:jpeg,png,svg,jpg|max:2048'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);

        // Simpan input lama secara manual
        session()->flash('data_failed_edit', request()->input());

        $exception->redirectTo = route('project-view-data');

        throw $exception;
    }
}
