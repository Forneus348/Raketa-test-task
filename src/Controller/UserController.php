<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Request;
use App\Core\Controller;
use App\Service\UserService;
use App\Repository\UserRepository;
use App\Repository\BookRepository;
use App\Repository\AccessPermissionRepository;
use Config\Database;

class UserController extends Controller
{
    private UserService $userService;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $userRepo = new UserRepository($pdo);
        $bookRepo = new BookRepository($pdo);
        $accessRepo = new AccessPermissionRepository($pdo);
        $this->userService = new UserService($userRepo, $bookRepo, $accessRepo);
    }

    public function list(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $users = $this->userService->listUsers();
        return $this->jsonResponse($users);
    }

    public function grantAccess(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $grantedUserId = (int)$request->getAttribute('id');

        try {
            $this->userService->grantAccess($userId, $grantedUserId);
            return $this->jsonResponse(['message' => 'Access granted successfully']);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (\RuntimeException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], $e->getCode() ?: 404);
        }
    }

    public function userBooks(Request $request): string
    {
        $currentUserId = $this->getCurrentUserId($request);
        if (!$currentUserId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $ownerId = (int)$request->getAttribute('id');

        try {
            $books = $this->userService->getUserBooks($ownerId, $currentUserId);
            return $this->jsonResponse($books);
        } catch (\RuntimeException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], $e->getCode() ?: 403);
        }
    }
}