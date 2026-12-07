<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    use \App\Http\Controllers\Concerns\FiltersAndPaginates;

    public function index(Request $request): JsonResponse
    {
        return $this->filterAndPaginate(
            $request,
            Client::with(['accounts', 'loans']),
            like: ['first_name', 'last_name', 'email', 'phone'],
            exact: ['id'],
            dates: ['birth_date', 'created_at', 'updated_at'],
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'nullable|string|max:50',
            'birth_date' => 'nullable|date',
        ]);

        return response()->json(['data' => Client::create($data)], 201);
    }

    public function show(Client $client): JsonResponse
    {
        return response()->json(['data' => $client->load(['accounts', 'loans'])]);
    }

    public function update(Request $request, Client $client): JsonResponse
    {
        $data = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:50',
            'birth_date' => 'nullable|date',
        ]);

        $client->update($data);

        return response()->json(['data' => $client]);
    }

    public function destroy(Client $client): JsonResponse
    {
        $client->delete();

        return response()->json(['message' => 'Client deleted']);
    }
}