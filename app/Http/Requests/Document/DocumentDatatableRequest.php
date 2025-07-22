<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class DocumentDatatableRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'filter' => [
                'nullable',
                'string',
                \Illuminate\Validation\Rule::in(['folders', 'files']),
            ],
        ];
    }
}