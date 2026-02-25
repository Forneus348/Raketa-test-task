<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Request;
use App\Core\Controller;
use App\Service\AuthService;
use App\Repository\UserRepository;
use App\Repository\AccessPermissionRepository; // если нужен
use App\Repository\BookRepository; // если нужен

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        $pdo = \Database::getConnection();
        $userRepo = new UserRepository($pdo);
        $this->authService = new AuthService($userRepo);
    }

    public function register(Request $request): string
    {
        $data = $request->getParsedBody();

        try {
            $result = $this->authService->register(
                trim($data['username'] ?? ''),
                trim($data['email'] ?? ''),
                $data['password'] ?? '',
                $data['password_confirm'] ?? ''
            );
            return $this->jsonResponse($result, 201);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (\RuntimeException $e) {
            $code = $e->getCode() ?: 400;
            return $this->jsonResponse(['error' => $e->getMessage()], $code);
        }
    }

    public function login(Request $request): string
    {
        $data = $request->getParsedBody();

        try {
            $result = $this->authService->login(
                trim($data['username'] ?? ''),
                $data['password'] ?? ''
            );
            return $this->jsonResponse($result);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (\RuntimeException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], $e->getCode() ?: 401);
        }
    }

    public function me(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        try {
            $result = $this->authService->me($userId);
            return $this->jsonResponse($result);
        } catch (\RuntimeException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], $e->getCode() ?: 404);
        }
    }
}