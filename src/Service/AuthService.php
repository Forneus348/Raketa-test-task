<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\UserRepository;
use Firebase\JWT\JWT;

class AuthService
{
    private UserRepository $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function register(string $username, string $email, string $password, string $passwordConfirm): array
    {
        if (empty($username) || empty($email) || empty($password) || empty($passwordConfirm)) {
            throw new \InvalidArgumentException('All fields are required');
        }

        if ($password !== $passwordConfirm) {
            throw new \InvalidArgumentException('Passwords do not match');
        }

        if ($this->userRepo->existsByUsernameOrEmail($username, $email)) {
            throw new \RuntimeException('Username or email already exists', 409);
        }

        $user = new \App\Model\User();
        $user->username = $username;
        $user->email = $email;
        $user->password = password_hash($password, PASSWORD_DEFAULT);

        $id = $this->userRepo->create($user);

        return ['id' => $id, 'username' => $username, 'email' => $email];
    }

    public function login(string $username, string $password): array
    {
        if (empty($username) || empty($password)) {
            throw new \InvalidArgumentException('Username and password required');
        }

        $user = $this->userRepo->findByUsername($username);
        if (!$user || !password_verify($password, $user->password)) {
            throw new \RuntimeException('Invalid credentials', 401);
        }

        $payload = [
            'user_id' => $user->id,
            'username' => $user->username,
            'exp' => time() + 3600
        ];

        $token = JWT::encode($payload, JWT_SECRET, 'HS256');

        return [
            'message' => 'Login successful',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email
            ]
        ];
    }

    public function me(int $userId): array
    {
        $user = $this->userRepo->findById($userId);
        if (!$user) {
            throw new \RuntimeException('User not found', 404);
        }
        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email
        ];
    }
}