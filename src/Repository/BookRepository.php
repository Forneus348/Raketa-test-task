<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Book;
use PDO;

class BookRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findById(int $id): ?Book
    {
        $stmt = $this->db->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? $this->hydrate($data) : null;
    }

    public function findByUser(int $userId, bool $includeDeleted = false): array
    {
        $sql = "SELECT id, title FROM books WHERE user_id = ?";
        if (!$includeDeleted) {
            $sql .= " AND deleted_at IS NULL";
        }
        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(Book $book): int
    {
        $stmt = $this->db->prepare("INSERT INTO books (title, content, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$book->title, $book->content, $book->user_id]);
        return (int)$this->db->lastInsertId();
    }

    public function update(Book $book): bool
    {
        $stmt = $this->db->prepare("UPDATE books SET title = ?, content = ? WHERE id = ?");
        return $stmt->execute([$book->title, $book->content, $book->id]);
    }

    public function softDelete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare("UPDATE books SET deleted_at = NOW() WHERE id = ? AND user_id = ? AND deleted_at IS NULL");
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }

    public function restore(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare("UPDATE books SET deleted_at = NULL WHERE id = ? AND user_id = ? AND deleted_at IS NOT NULL");
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }

    private function hydrate(array $data): Book
    {
        $book = new Book();
        $book->id = $data['id'];
        $book->title = $data['title'];
        $book->content = $data['content'];
        $book->user_id = $data['user_id'];
        $book->created_at = $data['created_at'];
        $book->deleted_at = $data['deleted_at'];
        return $book;
    }
}