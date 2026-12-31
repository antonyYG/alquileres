<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContractRequest;
use App\Models\Building;
use App\Models\Client;
use App\Models\CommercialSpaces;
use App\Models\Contract;
use App\Services\ContractsService;
use Illuminate\Http\Request;

class ContractsController extends Controller
{
    public function __construct(
        protected ContractsService $service
    ){}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contracts = $this->service->getContracts(request()->all());
        return view('admin.contracts.index', compact('contracts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $client = Client::select('cli_id','cli_full_name')->get();
        $building = Building::select('bui_id','bui_name','bui_service_amount','bui_slug')->get();
        return view('admin.contracts.create', compact('client', 'building'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContractRequest $request)
    {
        $this->service->createContract($request->validated());

        return redirect()->route('admin.contracts.index')->with('success', 'Contrato creado exitosamente.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Contract $contract)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contract $contract)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contract $contract)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contract $contract)
    {
        //
    }

    public function getCommercialSpaces(Building $building)
    {
        $data = CommercialSpaces::whereHas('building', function ($query) use ($building) {
            $query->where('bui_slug', $building->bui_slug);
        })
        ->where('cs_status','DISPONIBLE') 
        ->select('cs_id','cs_code','cs_floor')
        ->get();

        return response()->json($data);

    }

}
