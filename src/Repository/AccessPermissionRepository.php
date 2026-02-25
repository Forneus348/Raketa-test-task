<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

class AccessPermissionRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function hasAccess(int $ownerId, int $userId): bool
    {
        $stmt = $this->db->prepare("SELECT id FROM access_permissions WHERE owner_id = ? AND granted_user_id = ?");
        $stmt->execute([$ownerId, $userId]);
        return (bool)$stmt->fetch();
    }

    public function grantAccess(int $ownerId, int $grantedUserId): bool
    {
        $stmt = $this->db->prepare("INSERT IGNORE INTO access_permissions (owner_id, granted_user_id) VALUES (?, ?)");
        return $stmt->execute([$ownerId, $grantedUserId]);
    }
}