<?php

namespace App\Controller;

use App\Entity\Client;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/clients')]
class ClientController extends BaseApiController
{
    #[Route('', name: 'clients_index', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        return $this->paginate(
            $request,
            Client::class,
            like: ['first_name' => 'firstName', 'last_name' => 'lastName', 'email' => 'email', 'phone' => 'phone'],
            exact: ['id' => 'id'],
            dates: ['birth_date' => 'birthDate'],
        );
    }

    #[Route('/{id<\d+>}', name: 'clients_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $client = $this->em->find(Client::class, $id);

        return $client
            ? $this->json(['data' => $client->toArray(true)])
            : $this->notFound('Client', $id);
    }

    #[Route('', name: 'clients_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = $this->body($request);
        if ($error = $this->missing($data, ['first_name', 'last_name', 'email'])) {
            return $error;
        }

        $client = new Client();
        $error = $this->fillEntity($client, $data) ?? $this->saveEntity($client);

        return $error ?? $this->json(['data' => $client->toArray()], 201);
    }

    #[Route('/{id<\d+>}', name: 'clients_update', methods: ['PATCH', 'PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $client = $this->em->find(Client::class, $id);
        if (!$client) {
            return $this->notFound('Client', $id);
        }

        $error = $this->fillEntity($client, $this->body($request)) ?? $this->saveEntity($client);

        return $error ?? $this->json(['data' => $client->toArray()]);
    }

    #[Route('/{id<\d+>}', name: 'clients_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $client = $this->em->find(Client::class, $id);
        if (!$client) {
            return $this->notFound('Client', $id);
        }

        return $this->removeEntity($client) ?? $this->json(['message' => 'Client deleted']);
    }
}
