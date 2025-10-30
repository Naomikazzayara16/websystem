<?php

namespace App\Http\Requests\SearchDataTable;

use Illuminate\Foundation\Http\FormRequest;

class SearchRequest extends FormRequest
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
        'search.value' => 'nullable|string|max:255', // ✅ ambil nilai input search dari DataTables
        'search.regex' => 'nullable|in:true,false,1,0,"true","false"',
    ];
}
}
