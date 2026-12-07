<?php

namespace App\Controller;

use App\Entity\Client;
use App\Entity\Loan;
use App\Entity\LoanType;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/loans')]
class LoanController extends BaseApiController
{
    #[Route('', name: 'loans_index', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        return $this->paginate(
            $request,
            Loan::class,
            like: ['status' => 'status'],
            exact: [
                'id' => 'id',
                'client_id' => 'client',
                'loan_type_id' => 'loanType',
                'amount' => 'amount',
                'term_months' => 'termMonths',
            ],
            dates: ['issued_at' => 'issuedAt'],
        );
    }

    #[Route('/{id<\d+>}', name: 'loans_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $loan = $this->em->find(Loan::class, $id);

        return $loan
            ? $this->json(['data' => $loan->toArray(true)])
            : $this->notFound('Loan', $id);
    }

    #[Route('', name: 'loans_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = $this->body($request);
        if ($error = $this->missing($data, ['client_id', 'loan_type_id', 'amount', 'term_months'])) {
            return $error;
        }

        $client = $this->em->find(Client::class, (int) $data['client_id']);
        if (!$client) {
            return $this->json(['error' => 'Client ' . $data['client_id'] . ' not found'], 422);
        }

        $type = $this->em->find(LoanType::class, (int) $data['loan_type_id']);
        if (!$type) {
            return $this->json(['error' => 'Loan type ' . $data['loan_type_id'] . ' not found'], 422);
        }

        $loan = (new Loan())->setClient($client)->setLoanType($type);
        $error = $this->fillEntity($loan, $data) ?? $this->saveEntity($loan);

        return $error ?? $this->json(['data' => $loan->toArray()], 201);
    }

    #[Route('/{id<\d+>}', name: 'loans_update', methods: ['PATCH', 'PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $loan = $this->em->find(Loan::class, $id);
        if (!$loan) {
            return $this->notFound('Loan', $id);
        }

        $data = $this->body($request);
        if (isset($data['client_id'])) {
            $client = $this->em->find(Client::class, (int) $data['client_id']);
            if (!$client) {
                return $this->json(['error' => 'Client ' . $data['client_id'] . ' not found'], 422);
            }
            $loan->setClient($client);
        }
        if (isset($data['loan_type_id'])) {
            $type = $this->em->find(LoanType::class, (int) $data['loan_type_id']);
            if (!$type) {
                return $this->json(['error' => 'Loan type ' . $data['loan_type_id'] . ' not found'], 422);
            }
            $loan->setLoanType($type);
        }

        $error = $this->fillEntity($loan, $data) ?? $this->saveEntity($loan);

        return $error ?? $this->json(['data' => $loan->toArray()]);
    }

    #[Route('/{id<\d+>}', name: 'loans_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $loan = $this->em->find(Loan::class, $id);
        if (!$loan) {
            return $this->notFound('Loan', $id);
        }

        return $this->removeEntity($loan) ?? $this->json(['message' => 'Loan deleted']);
    }
}
