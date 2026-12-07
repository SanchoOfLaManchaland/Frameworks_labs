<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    use \App\Http\Controllers\Concerns\FiltersAndPaginates;

    public function index(Request $request): JsonResponse
    {
        return $this->filterAndPaginate(
            $request,
            Account::with('client'),
            like: ['account_number', 'currency'],
            exact: ['id', 'client_id', 'balance'],
            dates: ['created_at', 'updated_at'],
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'account_number' => 'required|string|max:34|unique:accounts,account_number',
            'balance' => 'nullable|numeric|min:0',
            'currency' => 'nullable|string|size:3',
        ]);

        return response()->json(['data' => Account::create($data)], 201);
    }

    public function show(Account $account): JsonResponse
    {
        return response()->json(['data' => $account->load(['client', 'payments'])]);
    }

    public function update(Request $request, Account $account): JsonResponse
    {
        $data = $request->validate([
            'client_id' => 'sometimes|exists:clients,id',
            'account_number' => 'sometimes|string|max:34|unique:accounts,account_number,' . $account->id,
            'balance' => 'sometimes|numeric|min:0',
            'currency' => 'sometimes|string|size:3',
        ]);

        $account->update($data);

        return response()->json(['data' => $account]);
    }

    public function destroy(Account $account): JsonResponse
    {
        $account->delete();

        return response()->json(['message' => 'Account deleted']);
    }
}