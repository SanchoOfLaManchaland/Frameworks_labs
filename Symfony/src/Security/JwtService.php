<?php

namespace App\Security;

use App\Entity\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class JwtService
{
    public const TTL = 3600;

    public function __construct(#[Autowire('%env(JWT_SECRET)%')] private string $secret)
    {
    }

    public function create(User $user): string
    {
        $now = time();

        return JWT::encode([
            'iss' => 'bank-api',
            'iat' => $now,
            'exp' => $now + self::TTL,
            'sub' => $user->getId(),
            'email' => $user->getEmail(),
            'role' => $user->getRoleName(),
        ], $this->secret, 'HS256');
    }

    public function decode(string $token): object
    {
        return JWT::decode($token, new Key($this->secret, 'HS256'));
    }
}
