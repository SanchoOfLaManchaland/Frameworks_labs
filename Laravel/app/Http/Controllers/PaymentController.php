<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    use \App\Http\Controllers\Concerns\FiltersAndPaginates;

    public function index(Request $request): JsonResponse
    {
        return $this->filterAndPaginate(
            $request,
            Payment::with(['loan', 'account']),
            exact: ['id', 'loan_id', 'account_id', 'amount'],
            dates: ['paid_at', 'created_at', 'updated_at'],
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'account_id' => 'required|exists:accounts,id',
            'amount' => 'required|numeric|min:0.01',
            'paid_at' => 'required|date',
        ]);

        return response()->json(['data' => Payment::create($data)], 201);
    }

    public function show(Payment $payment): JsonResponse
    {
        return response()->json(['data' => $payment->load(['loan', 'account'])]);
    }

    public function update(Request $request, Payment $payment): JsonResponse
    {
        $data = $request->validate([
            'loan_id' => 'sometimes|exists:loans,id',
            'account_id' => 'sometimes|exists:accounts,id',
            'amount' => 'sometimes|numeric|min:0.01',
            'paid_at' => 'sometimes|date',
        ]);

        $payment->update($data);

        return response()->json(['data' => $payment]);
    }

    public function destroy(Payment $payment): JsonResponse
    {
        $payment->delete();

        return response()->json(['message' => 'Payment deleted']);
    }
}