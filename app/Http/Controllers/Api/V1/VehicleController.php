<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Http\Resources\VehicleResource;
use App\Models\Client;
use App\Models\Vehicle;

class VehicleController extends Controller
{
    public function store(StoreVehicleRequest $request, string $public_id)
    {
        $client = Client::where('public_id', $public_id)->firstOrFail();

        $data = $request->validated();

        if ($vehicle = Vehicle::where('client_id', $client->id)->where('chassis_number', $data['chassis_number'])->exists()) {
            $vehicle->update($data);
        }else{
            $data['client_id']  = $client->id;
            $vehicle = Vehicle::create($data);
        }

        return new VehicleResource($vehicle->load('client'));
    }


    public function update(UpdateVehicleRequest $request, string $public_id)
    {
        $vehicle = Vehicle::where('public_id', $public_id)->firstOrFail();

        $data = $request->validated();

        $vehicle->update($data);

        return new VehicleResource($vehicle->load('client'));
    }


    public function show(string $public_id)
    {
        $vehicle = Vehicle::where('public_id', $public_id)
            ->with('client')
            ->firstOrFail();

        return new VehicleResource($vehicle);
    }

    public function destroy(string $public_id)
    {
        $vehicle = Vehicle::where('public_id', $public_id)->firstOrFail();
        $vehicle->delete();

        return response()->json(['success' => true]);
    }
}
