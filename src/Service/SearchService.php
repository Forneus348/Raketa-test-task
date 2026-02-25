<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\BookRepository;

class SearchService
{
    private BookRepository $bookRepo;

    public function __construct(BookRepository $bookRepo)
    {
        $this->bookRepo = $bookRepo;
    }

    public function searchBooks(string $query): array
    {
        $results = [];

        $googleUrl = "https://www.googleapis.com/books/v1/volumes?q=" . urlencode($query);
        $googleResponse = @file_get_contents($googleUrl);
        if ($googleResponse !== false) {
            $googleData = json_decode($googleResponse, true);
            if (isset($googleData['items'])) {
                foreach ($googleData['items'] as $item) {
                    $volumeInfo = $item['volumeInfo'] ?? [];
                    $results[] = [
                        'source' => 'google',
                        'id' => $item['id'] ?? null,
                        'title' => $volumeInfo['title'] ?? 'No title',
                        'description' => $volumeInfo['description'] ?? '',
                        'url' => $volumeInfo['infoLink'] ?? null
                    ];
                }
            }
        }

        $mifUrl = "https://www.mann-ivanov-ferber.ru/book/search.ajax?q=" . urlencode($query);
        $mifResponse = @file_get_contents($mifUrl);
        if ($mifResponse !== false) {
            $mifData = json_decode($mifResponse, true);
            if (is_array($mifData)) {
                foreach ($mifData as $item) {
                    $results[] = [
                        'source' => 'mif',
                        'id' => null,
                        'title' => $item['title'] ?? 'No title',
                        'description' => '',
                        'url' => $item['url'] ?? null
                    ];
                }
            }
        }

        return $results;
    }

    public function saveFromSearch(int $userId, string $title, string $description, string $url): array
    {
        if (empty($title)) {
            throw new \InvalidArgumentException('Title is required');
        }

        $content = $description;
        if (!empty($url)) {
            $content .= "\n\nSource: " . $url;
        }

        if (empty($content)) {
            $content = $title;
        }

        $book = new \App\Model\Book();
        $book->title = $title;
        $book->content = $content;
        $book->user_id = $userId;

        $id = $this->bookRepo->create($book);

        return ['id' => $id, 'title' => $title, 'content' => $content];
    }
}