<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\UserRepository;
use App\Repository\BookRepository;
use App\Repository\AccessPermissionRepository;

class UserService
{
    private UserRepository $userRepo;
    private BookRepository $bookRepo;
    private AccessPermissionRepository $accessRepo;

    public function __construct(
        UserRepository $userRepo,
        BookRepository $bookRepo,
        AccessPermissionRepository $accessRepo
    ) {
        $this->userRepo = $userRepo;
        $this->bookRepo = $bookRepo;
        $this->accessRepo = $accessRepo;
    }

    public function listUsers(): array
    {
        return $this->userRepo->findAll();
    }

    public function grantAccess(int $ownerId, int $grantedUserId): void
    {
        if ($ownerId === $grantedUserId) {
            throw new \InvalidArgumentException('Cannot grant access to yourself');
        }

        $grantedUser = $this->userRepo->findById($grantedUserId);
        if (!$grantedUser) {
            throw new \RuntimeException('User not found', 404);
        }

        $this->accessRepo->grantAccess($ownerId, $grantedUserId);
    }

    public function getUserBooks(int $ownerId, int $currentUserId): array
    {
        if (!$this->accessRepo->hasAccess($ownerId, $currentUserId)) {
            throw new \RuntimeException('You do not have access to this user\'s library', 403);
        }

        return $this->bookRepo->findByUser($ownerId);
    }
}