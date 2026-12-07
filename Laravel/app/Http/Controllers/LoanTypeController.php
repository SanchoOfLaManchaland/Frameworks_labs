<?php

namespace App\Http\Controllers;

use App\Models\LoanType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LoanTypeController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => LoanType::withCount('loans')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'max_amount' => 'required|numeric|min:1',
            'max_term_months' => 'required|integer|min:1',
        ]);

        return response()->json(['data' => LoanType::create($data)], 201);
    }

    public function show(LoanType $loanType): JsonResponse
    {
        return response()->json(['data' => $loanType->load('loans')]);
    }

    public function update(Request $request, LoanType $loanType): JsonResponse
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'interest_rate' => 'sometimes|numeric|min:0|max:100',
            'max_amount' => 'sometimes|numeric|min:1',
            'max_term_months' => 'sometimes|integer|min:1',
        ]);

        $loanType->update($data);

        return response()->json(['data' => $loanType]);
    }

    public function destroy(LoanType $loanType): JsonResponse
    {
        if ($loanType->loans()->exists()) {
            return response()->json(['message' => 'Loan type is used by loans'], 409);
        }

        $loanType->delete();

        return response()->json(['message' => 'Loan type deleted']);
    }
}