<?php
namespace App\Services;

use App\Models\Building;

class BuildingService
{
    public function getBuildings($data)
    {   
        $query = Building::query();

        $query->when($data['search'] ?? null,function($query,$search){
            $query->where('bui_name','like','%'.$search.'%')
            ->orWhere('bui_code','like','%'.$search.'%');
        });
    
        return $query->paginate(10);
    }
}


?>