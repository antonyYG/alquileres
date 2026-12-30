<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class StoreBuildingRequest extends FormRequest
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
            'buiName' => 'required|string|max:150',
            'buiAddress' => 'required|string|max:255',
            'buiFloors' => 'required|integer|min:1',
        ];
    }
    #[Override]
    public function attributes()
    {
        return [
            'buiName' => 'nombre',
            'buiAddress' => 'dirección',
            'buiFloors' => 'pisos',
        ];
    }
}
