<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\VehicleCatalog;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $buscar = $request->buscar;

    $vehicles = Vehicle::with('client')
        ->when($buscar, function($query) use ($buscar){

            $query->where('brand','like',"%{$buscar}%")
                ->orWhere('model','like',"%{$buscar}%")
                ->orWhere('year','like',"%{$buscar}%")
                ->orWhereHas('client', function($q) use ($buscar){
                        $q->where('name','like',"%{$buscar}%");
                });

        })
        ->get();

    return view('admin.vehiculos.index', compact('vehicles','buscar'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $clients = Client::orderBy('name')->get();

    return view('admin.vehiculos.create', compact('clients'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'client_id' => 'required',
        'brand' => 'required',
        'model' => 'required',
        'year' => 'required',
        'color' => 'required',
        'mileage' => 'required'
    ]);

    Vehicle::create($request->all());

    return redirect()->route('vehiculos.index')
        ->with('success','Vehículo registrado correctamente');
}

    /**
     * Display the specified resource.
     */
    public function show(Vehicle $vehicle)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicle $vehiculo)
{
    $clients = Client::orderBy('name')->get();

    return view('admin.vehiculos.edit', compact(
        'vehiculo',
        'clients'
    ));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vehicle $vehiculo)
{
    $validated = $request->validate([
        'client_id' => 'required|exists:clients,id',
        'brand' => 'required|string|max:50',
        'model' => 'required|string|max:50',
        'year' => 'required|integer|min:1950|max:2035',
        'engine' => 'nullable|string|max:50',
        'color' => 'required|string|max:30',
        'plates' => 'nullable|string|max:20',
        'vin' => 'nullable|string|max:30',
        'mileage' => 'required|integer|min:0',
    ]);

    $vehiculo->update($validated);

    return redirect()
        ->route('vehiculos.index')
        ->with('success', 'Vehículo actualizado correctamente.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicle $vehiculo)
{
    $vehiculo->delete();

    return redirect()->route('vehiculos.index')
        ->with('success', 'Vehículo eliminado correctamente.');
}

    public function storeAjax(Request $request)
{
    $request->validate([
        'client_id' => 'required|exists:clients,id',
        'brand' => 'required|string|max:50',
        'model' => 'required|string|max:50',
        'year' => 'required|integer|min:1950|max:2035',
        'color' => 'required|string|max:30',
        'plates' => 'nullable|string|max:20',
        'vin' => 'nullable|string|max:30',
        'mileage' => 'required|integer|min:0'
    ]);

    $vehicle = Vehicle::create($request->all());

    return response()->json([
        'success' => true,
        'vehicle' => $vehicle
    ]);
}

public function getBrands($year)
{
    return VehicleCatalog::where('year',$year)
        ->select('brand')
        ->distinct()
        ->orderBy('brand')
        ->pluck('brand');
}

public function getModels($year,$brand)
{
    return VehicleCatalog::where('year',$year)
        ->where('brand',$brand)
        ->select('model')
        ->distinct()
        ->orderBy('model')
        ->pluck('model');
}

public function getEngines($year,$brand,$model)
{
    return VehicleCatalog::where('year',$year)
        ->where('brand',$brand)
        ->where('model',$model)
        ->select('engine')
        ->distinct()
        ->orderBy('engine')
        ->pluck('engine');
}

public function getYears()
{
    return VehicleCatalog::select('year')
        ->distinct()
        ->orderByDesc('year')
        ->pluck('year');
}
}
