<?php

namespace App\Controller;

use App\Entity\User;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/users')]
class UserController extends BaseApiController
{
    #[Route('', name: 'users_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $users = $this->em->getRepository(User::class)->findAll();

        return $this->json(['data' => array_map(fn (User $u) => $u->toArray(), $users)]);
    }

    #[Route('/{id<\d+>}/role', name: 'users_role', methods: ['PATCH', 'PUT'])]
    public function changeRole(int $id, Request $request): JsonResponse
    {
        $user = $this->em->find(User::class, $id);
        if (!$user) {
            return $this->notFound('User', $id);
        }

        $data = $this->body($request);
        if ($error = $this->missing($data, ['role'])) {
            return $error;
        }

        if (!is_string($data['role']) || !isset(User::ROLES[$data['role']])) {
            return $this->json(['error' => 'Role must be one of: client, manager, admin'], 422);
        }

        $user->setRoleName($data['role']);

        return $this->saveEntity($user) ?? $this->json(['data' => $user->toArray()]);
    }
}
