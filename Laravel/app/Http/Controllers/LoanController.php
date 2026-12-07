<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Loan::with(['client', 'loanType'])->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'loan_type_id' => 'required|exists:loan_types,id',
            'amount' => 'required|numeric|min:1',
            'term_months' => 'required|integer|min:1',
            'status' => 'nullable|in:pending,active,closed',
            'issued_at' => 'nullable|date',
        ]);

        return response()->json(['data' => Loan::create($data)], 201);
    }

    public function show(Loan $loan): JsonResponse
    {
        return response()->json(['data' => $loan->load(['client', 'loanType', 'payments'])]);
    }

    public function update(Request $request, Loan $loan): JsonResponse
    {
        $data = $request->validate([
            'client_id' => 'sometimes|exists:clients,id',
            'loan_type_id' => 'sometimes|exists:loan_types,id',
            'amount' => 'sometimes|numeric|min:1',
            'term_months' => 'sometimes|integer|min:1',
            'status' => 'sometimes|in:pending,active,closed',
            'issued_at' => 'nullable|date',
        ]);

        $loan->update($data);

        return response()->json(['data' => $loan]);
    }

    public function destroy(Loan $loan): JsonResponse
    {
        $loan->delete();

        return response()->json(['message' => 'Loan deleted']);
    }
}