<?php

namespace App\Controller;

use App\Entity\Account;
use App\Entity\Client;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/accounts')]
class AccountController extends BaseApiController
{
    #[Route('', name: 'accounts_index', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        return $this->paginate(
            $request,
            Account::class,
            like: ['account_number' => 'accountNumber', 'currency' => 'currency'],
            exact: ['id' => 'id', 'client_id' => 'client', 'balance' => 'balance'],
        );
    }

    #[Route('/{id<\d+>}', name: 'accounts_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $account = $this->em->find(Account::class, $id);

        return $account
            ? $this->json(['data' => $account->toArray(true)])
            : $this->notFound('Account', $id);
    }

    #[Route('', name: 'accounts_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = $this->body($request);
        if ($error = $this->missing($data, ['client_id', 'account_number'])) {
            return $error;
        }

        $client = $this->em->find(Client::class, (int) $data['client_id']);
        if (!$client) {
            return $this->json(['error' => 'Client ' . $data['client_id'] . ' not found'], 422);
        }

        $account = (new Account())->setClient($client);
        $error = $this->fillEntity($account, $data) ?? $this->saveEntity($account);

        return $error ?? $this->json(['data' => $account->toArray()], 201);
    }

    #[Route('/{id<\d+>}', name: 'accounts_update', methods: ['PATCH', 'PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $account = $this->em->find(Account::class, $id);
        if (!$account) {
            return $this->notFound('Account', $id);
        }

        $data = $this->body($request);
        if (isset($data['client_id'])) {
            $client = $this->em->find(Client::class, (int) $data['client_id']);
            if (!$client) {
                return $this->json(['error' => 'Client ' . $data['client_id'] . ' not found'], 422);
            }
            $account->setClient($client);
        }

        $error = $this->fillEntity($account, $data) ?? $this->saveEntity($account);

        return $error ?? $this->json(['data' => $account->toArray()]);
    }

    #[Route('/{id<\d+>}', name: 'accounts_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $account = $this->em->find(Account::class, $id);
        if (!$account) {
            return $this->notFound('Account', $id);
        }

        return $this->removeEntity($account) ?? $this->json(['message' => 'Account deleted']);
    }
}
