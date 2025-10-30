<?php

namespace App\Http\Requests\Reimbursement;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class EditReimbursementRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $payload = $this->all();

        if (array_key_exists('total_amount_edit', $payload)) {
            $payload['total_amount_edit'] = $this->normalizeCurrency($payload['total_amount_edit']);
        }
        if (array_key_exists('total_paid_amount_edit', $payload)) {
            $payload['total_paid_amount_edit'] = $this->normalizeCurrency($payload['total_paid_amount_edit']);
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
        $rules = [
            'title_edit' => 'required|string|max:255',
            'category_reimburse_id_edit' => 'required|exists:parameter_details,id',
            'total_amount_edit' => 'required|numeric|min:0',
            'total_paid_amount_edit' => 'nullable|numeric|min:0',
            'status_reimburse_id_edit' => 'sometimes|nullable|exists:parameter_details,id',
            'reason_reimburse_edit' => 'sometimes|nullable|string|max:255',
            'details' => 'sometimes|array',
            'details.*.description' => 'nullable|string|max:255',
            'details.*.type_reimburse_id' => 'nullable|exists:parameter_details,id',
            'details.*.project' => 'nullable|string|max:255',
            'details.*.amount' => 'nullable|numeric|min:0',
            'details.*.reimbursed_amount' => 'nullable|numeric|min:0',
            'details.*.is_new' => 'nullable|boolean',
        ];

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'title_edit' => 'title',
            'category_reimburse_id_edit' => 'category',
            'total_amount_edit' => 'total amount',
            'total_paid_amount_edit' => 'total paid amount',
            'status_reimburse_id_edit' => 'status',
            'reason_reimburse_edit' => 'reason',
            'details.*.description' => 'detail description',
            'details.*.type_reimburse_id' => 'detail type',
            'details.*.project' => 'detail project',
            'details.*.amount' => 'detail amount',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $exception = new ValidationException($validator);
        session()->flash('data_failed_edit', request()->input());
        $exception->redirectTo = route('finance-reimbursement-request-view-data');
        throw $exception;
    }
}


