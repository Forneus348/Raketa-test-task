<?php

declare(strict_types=1);

namespace App\Model;

class AccessPermission
{
    public int $owner_id;
    public int $granted_user_id;
}