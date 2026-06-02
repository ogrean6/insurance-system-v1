<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Models\Client;

class ClientController extends Controller
{
    public function store(StoreClientRequest $request)
    {
        $data = $request->validated();
        $client = Client::where('national_id_number', $data['national_id_number'])->first();

        if ($client) {
            $client->update($data);
        }else{
            $client = Client::create($data);
        }

        return new ClientResource($client);
    }

    public function update(UpdateClientRequest $request, string $public_id)
    {
        $client = Client::where('public_id', $public_id)->firstOrFail();
        $data = $request->validated();

        $client->update($data);

        return new ClientResource($client);

    }

    public function show(string $public_id)
    {
        $client = Client::where('public_id', $public_id)->firstOrFail();

        return new ClientResource($client);
    }

    public function destroy(string $public_id)
    {
        $client = Client::where('public_id', $public_id)->firstOrFail();
        $client->delete();

        return response()->json(['success' => true]);
    }
}
