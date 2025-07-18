<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class PinFolderRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {

        return [
            'folder_guid' => 'required|uuid',
        ];
    }
}