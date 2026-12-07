<?php

namespace App\Controller;

use App\Entity\User;
use App\Security\JwtService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/auth')]
class AuthController extends BaseApiController
{
    public function __construct(
        EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
        private JwtService $jwt,
    ) {
        parent::__construct($em);
    }

    #[Route('/register', name: 'auth_register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $data = $this->body($request);
        if ($error = $this->missing($data, ['email', 'password'])) {
            return $error;
        }

        if (!is_string($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->json(['error' => 'Invalid email'], 422);
        }

        if (!is_string($data['password']) || strlen($data['password']) < 6) {
            return $this->json(['error' => 'Password must be at least 6 characters'], 422);
        }

        if ($this->em->getRepository(User::class)->findOneBy(['email' => $data['email']])) {
            return $this->json(['error' => 'User with this email already exists'], 409);
        }

        $user = (new User())->setEmail($data['email']);
        $user->setPassword($this->hasher->hashPassword($user, $data['password']));

        if ($error = $this->saveEntity($user)) {
            return $error;
        }

        return $this->json(['data' => $this->tokenPayload($user)], 201);
    }

    #[Route('/login', name: 'auth_login', methods: ['POST'])]
    public function login(Request $request): JsonResponse
    {
        $data = $this->body($request);
        if ($error = $this->missing($data, ['email', 'password'])) {
            return $error;
        }

        $user = is_string($data['email'])
            ? $this->em->getRepository(User::class)->findOneBy(['email' => $data['email']])
            : null;

        if (!$user || !is_string($data['password']) || !$this->hasher->isPasswordValid($user, $data['password'])) {
            return $this->json(['error' => 'Invalid credentials'], 401);
        }

        return $this->json(['data' => $this->tokenPayload($user)]);
    }

    #[Route('/me', name: 'auth_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->json(['data' => $user->toArray()]);
    }

    private function tokenPayload(User $user): array
    {
        return [
            'token' => $this->jwt->create($user),
            'token_type' => 'Bearer',
            'expires_in' => JwtService::TTL,
            'user' => $user->toArray(),
        ];
    }
}
