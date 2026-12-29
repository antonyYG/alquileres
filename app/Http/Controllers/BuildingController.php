<?php

namespace App\Http\Controllers;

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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Building $building)
    {
        //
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
    public function update(Request $request, Building $building)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Building $building)
    {
        //
    }
}
