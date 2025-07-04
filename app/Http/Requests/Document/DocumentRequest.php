<?php

namespace App\Http\Requests\Document1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Anyone who can access the route is allowed to perform a search.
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
        
            'search' => 'nullable|string|max:255',
            'type' => [
                'nullable',
                'string',
                Rule::in(['image', 'pdf']),
            ],
        ];
    }
}
