<?php

declare(strict_types=1);

namespace App\Model;

class Book
{
    public ?int $id = null;
    public string $title;
    public string $content;
    public int $user_id;
    public string $created_at;
    public ?string $deleted_at = null;
}