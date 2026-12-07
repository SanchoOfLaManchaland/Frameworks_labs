<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    public function create(User $user): string
    {
        $now = time();

        return JWT::encode([
            'iss' => 'bank-api',
            'iat' => $now,
            'exp' => $now + $this->ttl(),
            'sub' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
        ], $this->secret(), 'HS256');
    }

    public function decode(string $token): object
    {
        return JWT::decode($token, new Key($this->secret(), 'HS256'));
    }

    public function ttl(): int
    {
        return (int) config('jwt.ttl');
    }

    private function secret(): string
    {
        return (string) config('jwt.secret');
    }
}
