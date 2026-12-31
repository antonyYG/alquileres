<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContractRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'csId' => ['required', 'exists:commercial_spaces,cs_id'],
            'cliId' => ['required', 'exists:clients,cli_id'],
            'contSignatureDate' => ['required', 'date'],
            'contStartDate' => ['required', 'date'],
            'contEndDate' => ['required', 'date'],
            'contMonthlyAmount' => ['required', 'numeric', 'min:0'],
            'contGuaranteeAmount' => ['required', 'numeric', 'min:0'],
            'contObservations' => ['nullable', 'string'],
            'contPaymentDay' => ['required', 'integer', 'between:1,31'],
            'contDocument' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,png'],
        ];
    }
}
