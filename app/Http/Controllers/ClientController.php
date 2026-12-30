<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Imports\ClientImport;
use App\Models\Client;
use App\Services\ClientService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ClientController extends Controller
{
    public function __construct(
        protected ClientService $clientService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = $this->clientService->getClients(request()->all());
        return view('admin.client.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.client.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
        $client = $this->clientService->createClient($request->validated());

        return redirect()->route('admin.clients.index')->with('success', 'Cliente registrado correctamente.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Client $client)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        //
    }

    public function checkDni(Request $request)
    {
        $request->validate([
            'dni' => ['required', 'digits:8']
        ]);

        $result = $this->clientService->checkDni(
            $request->input('dni')
        );

        if (!$result) {
            return response()->json([
                'message' => 'No se encontraron datos del DNI.'
            ], 404);
        }

        return response()->json($result);
    }

    public function importCLient(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv']
        ]);

        Excel::import(new ClientImport,$request->file('file'));

        return redirect()->route('admin.clients.index')->with('success', 'Clientes importados correctamente.');

    }

}
