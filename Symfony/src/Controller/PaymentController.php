<?php

namespace App\Controller;

use App\Entity\Account;
use App\Entity\Loan;
use App\Entity\Payment;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/payments')]
class PaymentController extends BaseApiController
{
    #[Route('', name: 'payments_index', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        return $this->paginate(
            $request,
            Payment::class,
            exact: ['id' => 'id', 'loan_id' => 'loan', 'account_id' => 'account', 'amount' => 'amount'],
            dates: ['paid_at' => 'paidAt'],
        );
    }

    #[Route('/{id<\d+>}', name: 'payments_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $payment = $this->em->find(Payment::class, $id);

        return $payment
            ? $this->json(['data' => $payment->toArray()])
            : $this->notFound('Payment', $id);
    }

    #[Route('', name: 'payments_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = $this->body($request);
        if ($error = $this->missing($data, ['loan_id', 'account_id', 'amount', 'paid_at'])) {
            return $error;
        }

        $loan = $this->em->find(Loan::class, (int) $data['loan_id']);
        if (!$loan) {
            return $this->json(['error' => 'Loan ' . $data['loan_id'] . ' not found'], 422);
        }

        $account = $this->em->find(Account::class, (int) $data['account_id']);
        if (!$account) {
            return $this->json(['error' => 'Account ' . $data['account_id'] . ' not found'], 422);
        }

        $payment = (new Payment())->setLoan($loan)->setAccount($account);
        $error = $this->fillEntity($payment, $data) ?? $this->saveEntity($payment);

        return $error ?? $this->json(['data' => $payment->toArray()], 201);
    }

    #[Route('/{id<\d+>}', name: 'payments_update', methods: ['PATCH', 'PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $payment = $this->em->find(Payment::class, $id);
        if (!$payment) {
            return $this->notFound('Payment', $id);
        }

        $data = $this->body($request);
        if (isset($data['loan_id'])) {
            $loan = $this->em->find(Loan::class, (int) $data['loan_id']);
            if (!$loan) {
                return $this->json(['error' => 'Loan ' . $data['loan_id'] . ' not found'], 422);
            }
            $payment->setLoan($loan);
        }
        if (isset($data['account_id'])) {
            $account = $this->em->find(Account::class, (int) $data['account_id']);
            if (!$account) {
                return $this->json(['error' => 'Account ' . $data['account_id'] . ' not found'], 422);
            }
            $payment->setAccount($account);
        }

        $error = $this->fillEntity($payment, $data) ?? $this->saveEntity($payment);

        return $error ?? $this->json(['data' => $payment->toArray()]);
    }

    #[Route('/{id<\d+>}', name: 'payments_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $payment = $this->em->find(Payment::class, $id);
        if (!$payment) {
            return $this->notFound('Payment', $id);
        }

        return $this->removeEntity($payment) ?? $this->json(['message' => 'Payment deleted']);
    }
}
