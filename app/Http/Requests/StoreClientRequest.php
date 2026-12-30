<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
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
            'cliFullName' => 'required|string|max:255',
            'cliDni' => 'required|string|max_digits:8|unique:clients,cli_dni',
            'cliPhone' => 'required|string|max_digits:9|unique:clients,cli_phone',
            'cliDepartament' => 'required|string|max:50',
            'cliProvince' => 'required|string|max:50',
            'cliDistrict' => 'required|string|max:50',
            'cliAddress' => 'required|string|max:255',
            'cliFileDni' => 'required|file|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
