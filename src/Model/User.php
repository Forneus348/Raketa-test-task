<?php

declare(strict_types=1);

namespace App\Model;

class User
{
    public ?int $id = null;
    public string $username;
    public string $email;
    public string $password;
    public string $created_at;
}