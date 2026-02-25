<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Request;
use App\Core\Controller;
use App\Service\SearchService;
use App\Repository\BookRepository;
use Config\Database;

class SearchController extends Controller
{
    private SearchService $searchService;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $bookRepo = new BookRepository($pdo);
        $this->searchService = new SearchService($bookRepo);
    }

    public function search(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $query = $request->getQueryParams()['q'] ?? '';

        if (empty($query)) {
            return $this->jsonResponse(['error' => 'Search query required'], 400);
        }

        $results = $this->searchService->searchBooks($query);
        return $this->jsonResponse($results);
    }

    public function saveFromSearch(Request $request): string
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) {
            return $this->jsonResponse(['error' => 'Authentication required'], 401);
        }

        $data = $request->getParsedBody();

        try {
            $result = $this->searchService->saveFromSearch(
                $userId,
                trim($data['title'] ?? ''),
                trim($data['description'] ?? ''),
                trim($data['url'] ?? '')
            );
            return $this->jsonResponse($result, 201);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonResponse(['error' => $e->getMessage()], 400);
        }
    }
}