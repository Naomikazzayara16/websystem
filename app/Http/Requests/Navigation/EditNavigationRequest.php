<?php

namespace App\Http\Requests\Navigation;

use Illuminate\Foundation\Http\FormRequest;

class EditNavigationRequest extends FormRequest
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
            'name_edit' => 'required|string',
            'icon_edit' => 'nullable|string|max:255',
            'navbar_text_edit' => 'required|string|max:255',
            'has_page_edit' => 'required',
            'order_number_edit' => 'required|integer',
            'url_path_edit' => 'nullable|string|max:255',
            'slug_edit' => 'required|string|max:255',
            'is_label_edit' => 'required',
            'navbar_level_edit' => 'required|integer|min:1|max:3',
            'parent_id_edit' => 'nullable|exists:permissions,id'
        ];
    }
}
