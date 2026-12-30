<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBuildingRequest;
use App\Http\Requests\StoreCommercialSpacesRequest;
use App\Http\Requests\UpdateBuildingRequest;
use App\Models\Building;
use App\Services\BuildingService;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function __construct(
        protected BuildingService $buildingService
    ){}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buildings = $this->buildingService->getBuildings(request()->all());

        return view('admin.building.index', compact('buildings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.building.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBuildingRequest $request)
    {
        $this->buildingService->createBuilding($request->validated());

        return redirect()->route('admin.buildings.index')->with('success', 'Edificio registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Building $building)
    {
        $building->load('commercial_spaces');

        return view('admin.building.show', compact('building'));
    }

    public function storeCommercialSpace(StoreCommercialSpacesRequest $request, Building $building)
    {
        $this->buildingService->createCommercialSpace($building, $request->validated());

        return redirect()->route('admin.buildings.show', $building)
            ->with('success', 'Espacio comercial registrado correctamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Building $building)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBuildingRequest $request, Building $building)
    {
        $this->buildingService->updateBuilding($building, $request->validated());

        return redirect()->route('admin.buildings.index')->with('success', 'Edificio actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Building $building)
    {
        //
    }
}
