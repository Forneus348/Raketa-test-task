<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Request;
use App\Core\Controller;
use App\Service\BookService;
use App\Repository\BookRepository;
use App\Repository\AccessPermissionRepository;
use Config\Database;

class BookController extends Controller
{
    private BookService $bookService;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $bookRepo = new BookRepository($pdo);
        $accessRepo = new AccessPermissionRepository($pdo);
        $this->bookService = new BookService($bookRepo, $accessRepo);
    }

    public function list(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $books = $this->bookService->getUserBooks($userId);
        return $this->jsonResponse($books);
    }

    public function create(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $data = $request->getParsedBody();
        $files = $request->getUploadedFiles();
        $file = $files['file'] ?? null;

        try {
            $result = $this->bookService->createBook(
                $userId,
                trim($data['title'] ?? ''),
                $data['content'] ?? '',
                $file
            );
            return $this->jsonResponse($result, 201);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], 400);
        }
    }

    public function show(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $bookId = (int)$request->getAttribute('id');

        try {
            $book = $this->bookService->getBook($bookId, $userId);
            return $this->jsonResponse($book);
        } catch (\RuntimeException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], $e->getCode() ?: 404);
        }
    }

    public function update(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $bookId = (int)$request->getAttribute('id');
        $data = $request->getParsedBody();

        try {
            $result = $this->bookService->updateBook(
                $bookId,
                $userId,
                trim($data['title'] ?? ''),
                $data['content'] ?? ''
            );
            return $this->jsonResponse($result);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], 400);
        } catch (\RuntimeException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], $e->getCode() ?: 404);
        }
    }

    public function delete(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $bookId = (int)$request->getAttribute('id');

        try {
            $this->bookService->deleteBook($bookId, $userId);
            return $this->jsonResponse(['message' => 'Book deleted (can be restored)']);
        } catch (\RuntimeException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], $e->getCode() ?: 404);
        }
    }

    public function restore(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $bookId = (int)$request->getAttribute('id');

        try {
            $this->bookService->restoreBook($bookId, $userId);
            return $this->jsonResponse(['message' => 'Book restored']);
        } catch (\RuntimeException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], $e->getCode() ?: 404);
        }
    }
}