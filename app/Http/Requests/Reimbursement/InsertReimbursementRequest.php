<?php

namespace App\Http\Requests\Reimbursement;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class InsertReimbursementRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $payload = $this->all();

        if (array_key_exists('total_amount', $payload)) {
            $payload['total_amount'] = $this->normalizeCurrency($payload['total_amount']);
        }

        if (isset($payload['details']) && is_array($payload['details'])) {
            foreach ($payload['details'] as $index => $detail) {
                if (isset($detail['amount'])) {
                    $payload['details'][$index]['amount'] = $this->normalizeCurrency($detail['amount']);
                }
                if (isset($detail['reimbursed_amount'])) {
                    $payload['details'][$index]['reimbursed_amount'] = $this->normalizeCurrency($detail['reimbursed_amount']);
                }
            }
        }

        $this->merge($payload);
    }

    private function normalizeCurrency($value)
    {
        if (is_null($value)) {
            return $value;
        }
        if (is_int($value) || is_float($value)) {
            return $value;
        }
        if (is_string($value)) {
            $digitsOnly = preg_replace('/[^0-9]/', '', $value);
            if ($digitsOnly === '') {
                return null;
            }
            return (int) $digitsOnly;
        }
        return $value;
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'category_reimburse_id' => 'required|exists:parameter_details,id',
            'total_amount' => 'required|numeric|min:0',
            'details' => 'sometimes|array',
            'details.*.description' => 'nullable|string|max:255',
            'details.*.type_reimburse_id' => 'required|exists:parameter_details,id',
            'details.*.project' => 'nullable|string|max:255',
            'details.*.amount' => 'required|numeric|min:0',
            'details.*.reimbursed_amount' => 'nullable|numeric|min:0',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'title',
            'category_reimburse_id' => 'category',
            'total_amount' => 'total amount',
            'details.*.description' => 'detail description',
            'details.*.type_reimburse_id' => 'detail type',
            'details.*.project' => 'detail project',
            'details.*.amount' => 'detail amount',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        session()->flash('data_failed', request()->input());
        // Stay on Add form instead of going back to listing
        $exception->redirectTo = route('finance-reimbursement-request-view-data', ['add' => 1]);
        throw $exception;
    }
}


