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
            'name' => 'required|string',
            'icon' => 'nullable|string|max:255',
            'navbar_text' => 'required|string|max:255',
            'has_page_edit' => 'required',
            'order_number' => 'required|integer',
            'url_path' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255',
            'is_label' => 'required',
            'navbar_level' => 'required|integer|min:1|max:3',
            'parent_id' => 'nullable|exists:permissions,sidebar_menu_id'
        ];
    }
}
