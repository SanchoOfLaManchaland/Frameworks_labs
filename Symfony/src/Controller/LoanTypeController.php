<?php

namespace App\Controller;

use App\Entity\LoanType;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/loan-types')]
class LoanTypeController extends BaseApiController
{
    #[Route('', name: 'loan_types_index', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        return $this->paginate(
            $request,
            LoanType::class,
            like: ['name' => 'name'],
            exact: [
                'id' => 'id',
                'interest_rate' => 'interestRate',
                'max_amount' => 'maxAmount',
                'max_term_months' => 'maxTermMonths',
            ],
        );
    }

    #[Route('/{id<\d+>}', name: 'loan_types_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $type = $this->em->find(LoanType::class, $id);

        return $type
            ? $this->json(['data' => $type->toArray(true)])
            : $this->notFound('Loan type', $id);
    }

    #[Route('', name: 'loan_types_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = $this->body($request);
        if ($error = $this->missing($data, ['name', 'interest_rate', 'max_amount', 'max_term_months'])) {
            return $error;
        }

        $type = new LoanType();
        $error = $this->fillEntity($type, $data) ?? $this->saveEntity($type);

        return $error ?? $this->json(['data' => $type->toArray()], 201);
    }

    #[Route('/{id<\d+>}', name: 'loan_types_update', methods: ['PATCH', 'PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $type = $this->em->find(LoanType::class, $id);
        if (!$type) {
            return $this->notFound('Loan type', $id);
        }

        $error = $this->fillEntity($type, $this->body($request)) ?? $this->saveEntity($type);

        return $error ?? $this->json(['data' => $type->toArray()]);
    }

    #[Route('/{id<\d+>}', name: 'loan_types_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $type = $this->em->find(LoanType::class, $id);
        if (!$type) {
            return $this->notFound('Loan type', $id);
        }

        return $this->removeEntity($type) ?? $this->json(['message' => 'Loan type deleted']);
    }
}
