<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\BookRepository;
use App\Repository\AccessPermissionRepository;

class BookService
{
    private BookRepository $bookRepo;
    private AccessPermissionRepository $accessRepo;

    public function __construct(BookRepository $bookRepo, AccessPermissionRepository $accessRepo)
    {
        $this->bookRepo = $bookRepo;
        $this->accessRepo = $accessRepo;
    }

    public function getUserBooks(int $userId): array
    {
        return $this->bookRepo->findByUser($userId);
    }

    public function createBook(int $userId, string $title, string $content, ?array $uploadedFile = null): array
    {
        if ($uploadedFile && $uploadedFile['error'] === UPLOAD_ERR_OK) {
            $fileContent = file_get_contents($uploadedFile['tmp_name']);
            if (empty($content)) {
                $content = $fileContent;
            }
        }

        if (empty($title) || empty($content)) {
            throw new \InvalidArgumentException('Title and content (or file) are required');
        }

        $book = new \App\Model\Book();
        $book->title = $title;
        $book->content = $content;
        $book->user_id = $userId;

        $id = $this->bookRepo->create($book);

        return ['id' => $id, 'title' => $title, 'content' => $content];
    }

    public function getBook(int $bookId, int $currentUserId): array
    {
        $book = $this->bookRepo->findById($bookId);
        if (!$book || $book->deleted_at !== null) {
            throw new \RuntimeException('Book not found', 404);
        }

        if ($book->user_id !== $currentUserId && !$this->accessRepo->hasAccess($book->user_id, $currentUserId)) {
            throw new \RuntimeException('You do not have access to this book', 403);
        }

        return [
            'id' => $book->id,
            'title' => $book->title,
            'content' => $book->content,
            'author' => $this->getUsernameById($book->user_id) 
        ];
    }

    public function updateBook(int $bookId, int $userId, string $title, string $content): array
    {
        $book = $this->bookRepo->findById($bookId);
        if (!$book || $book->deleted_at !== null || $book->user_id !== $userId) {
            throw new \RuntimeException('Book not found or you are not the owner', 404);
        }

        if (empty($title) || empty($content)) {
            throw new \InvalidArgumentException('Title and content are required');
        }

        $book->title = $title;
        $book->content = $content;
        $this->bookRepo->update($book);

        return ['id' => $bookId, 'title' => $title, 'content' => $content];
    }

    public function deleteBook(int $bookId, int $userId): void
    {
        $deleted = $this->bookRepo->softDelete($bookId, $userId);
        if (!$deleted) {
            throw new \RuntimeException('Book not found or you are not the owner', 404);
        }
    }

    public function restoreBook(int $bookId, int $userId): void
    {
        $restored = $this->bookRepo->restore($bookId, $userId);
        if (!$restored) {
            throw new \RuntimeException('Book not found, not deleted, or you are not the owner', 404);
        }
    }

    private function getUsernameById(int $userId): string
    {
        // здесь пока заглушка
        return 'author_name'; 
    }
}