<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class FolderUpdateIconRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'icon' => 'required|string',
        ];
    }
}