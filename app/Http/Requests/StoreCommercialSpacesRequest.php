<?php

namespace App\Http\Requests;

use App\Enum\CommercialTypeEnum;
use App\Models\Building;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use Override;

class StoreCommercialSpacesRequest extends FormRequest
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
        /** @var Building $building */
        $building = $this->route('building');

        return [
            'csFloor' => ['required', 'integer', 'min:1', 'max:' . $building->bui_floors],
            'csType' => ['required',new Enum(CommercialTypeEnum::class)],
            'csWidth' => 'required|numeric|min:0.01|max:99999999.99',
            'csLength' => 'required|numeric|min:0.01|max:99999999.99',
            'csArea' => 'required|numeric|min:0.01|max:99999999.99',
            'csImagePath' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'csObservations' => 'nullable|string',
        ];
    }
    #[Override]
    public function attributes()
    {
        return[
            'csFloor' => 'piso',
            'csType' => 'tipo',
            'csWidth' => 'ancho',
            'csLength' => 'largo',
            'csArea' => 'área',
            'csImagePath' => 'imagen referencial',
            'csObservations' => 'observaciones'            
        ];
    }
}
