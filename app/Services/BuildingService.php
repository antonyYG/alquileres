<?php
namespace App\Services;

use App\Models\Building;
use App\Models\CommercialSpaces;
use Illuminate\Support\Str;
class BuildingService
{
    public function getBuildings(array $data){   
        $query = Building::query();

        $query->when($data['search'] ?? null,function($query,$search){
            $query->where('bui_name','like','%'.$search.'%')
            ->orWhere('bui_code','like','%'.$search.'%');
        });
    
        return $query->paginate(6);
    }
    public function createBuilding(array $data){
        $buiCode = $this->generateCodeRegistration();
        return Building::create([
            'bui_slug' => $this->generateSlug($data['buiName'], $buiCode),
            'bui_code' => $buiCode,
            'bui_name' => $data['buiName'],
            'bui_address' => $data['buiAddress'],
            'bui_floors' => $data['buiFloors'],
        ]);
    }
    public function updateBuilding(Building $building, array $data){
        return $building->update([
            'bui_service_amount' => $data['buiServiceAmount'] ?? $building->bui_service_amount
        ]);
    }
    public function createCommercialSpace(Building $building, array $data){
        $csCode = $this->generateCodeCommercialRegistration();
        return $building->commercial_spaces()->create([
            'cs_slug' => $this->generateSlugCommercialSpaces($csCode),
            'cs_code' => $csCode,
            'cs_floor' => $data['csFloor'],
            'cs_type' => $data['csType'],
            'cs_width' => $data['csWidth'],
            'cs_length' => $data['csLength'],
            'cs_area' => $data['csArea'],
            'cs_image_path' => isset($data['csImagePath'])
                ? $data['csImagePath']->store('commercial-spaces', 'public')
                : null,
            'cs_observations' => $data['csObservations'] ?? null,
        ]);
    }
    private function generateCodeRegistration(): string{
        do {
            $code = 'ED'.random_int(1000000, 9999999);
        } while (Building::where('bui_code', $code)->exists());

        return $code;
    }
    private function generateCodeCommercialRegistration(): string{
        do {
            $code = 'CS'.random_int(1000000, 9999999);
        } while (CommercialSpaces::where('cs_code', $code)->exists());

        return $code;
    }
    private function generateSlug(string $name, string $code): string{
        $base = $name.'-'.$code;
        return Str::slug($base);
    }
    private function generateSlugCommercialSpaces(string $code): string{
        $base = $code;
        return Str::slug($base);
    }
}