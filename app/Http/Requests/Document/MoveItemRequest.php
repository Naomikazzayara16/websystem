<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class MoveItemRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'item_id' => 'required|uuid',
            'item_type' => 'required|string|in:folder,file',
            'destination_folder_id' => 'nullable|uuid|exists:folders,id',
        ];
    }
}